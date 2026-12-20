<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;
use App\Models\OrderPayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

echo "========================================================\n";
echo "   GÉNÉRATION DU RAPPORT PDF D'AUDIT COMPARATIF CAISSE  \n";
echo "========================================================\n";

$auditDate = Carbon::now()->format('d/m/Y');

// 1. General Stats
$totalOrders = Order::count();
$deliveredOrders = Order::whereNotNull('actual_delivery_date')->count();

$crossDateOrders = Order::whereNotNull('actual_delivery_date')
    ->whereRaw('DATE(order_date) != DATE(actual_delivery_date)')
    ->where('paid_amount', '>', 0)
    ->orderByDesc('order_date')
    ->get();

$totalPaidAmount = floatval(Order::sum('paid_amount'));
$totalPaymentsSum = floatval(DB::table('order_payments')->sum('amount'));
$integrityDiff = abs($totalPaidAmount - $totalPaymentsSum);

$advanceSum = floatval(DB::table('order_payments')->where('payment_type', 'advance')->sum('amount'));
$deliverySum = floatval(DB::table('order_payments')->where('payment_type', 'delivery_balance')->sum('amount'));
$creditSum = floatval(DB::table('order_payments')->where('payment_type', 'credit_settlement')->sum('amount'));

$generalStats = [
    'totalOrders' => $totalOrders,
    'deliveredOrders' => $deliveredOrders,
    'crossDateOrders' => $crossDateOrders->count(),
    'totalPaidAmount' => $totalPaidAmount,
    'integrityDiff' => $integrityDiff,
    'advanceSum' => $advanceSum,
    'deliverySum' => $deliverySum,
    'creditSum' => $creditSum,
];

// 2. Daily Comparison
$dates = DB::select("
    SELECT DISTINCT d FROM (
        SELECT DATE(order_date) as d FROM orders
        UNION
        SELECT DATE(payment_date) as d FROM order_payments
    ) all_dates
    ORDER BY d ASC
");

$dailyComparison = [];
foreach ($dates as $row) {
    $date = $row->d;
    $oldVal = floatval(Order::whereDate('order_date', $date)->sum('paid_amount'));
    $newVal = floatval(OrderPayment::whereDate('payment_date', $date)->sum('amount'));
    $diff = $newVal - $oldVal;

    $dailyComparison[] = [
        'date' => $date,
        'date_formatted' => Carbon::parse($date)->format('d/m/Y'),
        'old_val' => $oldVal,
        'new_val' => $newVal,
        'diff' => $diff
    ];
}

// 3. Sample Orders
$sampleOrders = [];
foreach ($crossDateOrders->take(6) as $o) {
    $sampleOrders[] = [
        'ticket' => $o->ticket_number,
        'depot' => Carbon::parse($o->order_date)->format('d/m/Y H:i'),
        'depot_date' => Carbon::parse($o->order_date)->format('d/m/Y'),
        'retrait' => Carbon::parse($o->actual_delivery_date)->format('d/m/Y H:i'),
        'retrait_date' => Carbon::parse($o->actual_delivery_date)->format('d/m/Y'),
        'amount' => floatval($o->paid_amount)
    ];
}

// 4. Generate PDF via DomPDF
echo "[INFO] Compilation du modèle Blade en PDF via DomPDF...\n";

$pdf = Pdf::loadView('print.audit_report_pdf', compact('auditDate', 'generalStats', 'dailyComparison', 'sampleOrders'));
$pdf->setPaper('a4', 'portrait');

$pdfOutput = $pdf->output();

// 5. Save in target directories
$destinations = [
    base_path('rapports/Rapport_Audit_Caisse_Paradou_POS.pdf'),
    public_path('Rapport_Audit_Caisse_Paradou_POS.pdf'),
    getenv('USERPROFILE') . '/Desktop/Rapport_Audit_Caisse_Paradou_POS.pdf',
];

foreach ($destinations as $dest) {
    $dir = dirname($dest);
    if (!File::isDirectory($dir)) {
        File::makeDirectory($dir, 0755, true, true);
    }
    File::put($dest, $pdfOutput);
    $sizeKb = round(filesize($dest) / 1024, 2);
    echo "✓ PDF enregistré : {$dest} ({$sizeKb} Ko)\n";
}

echo "========================================================\n";
echo "           GÉNÉRATION DU RAPPORT TERMINÉE AVEC SUCCÈS   \n";
echo "========================================================\n";
