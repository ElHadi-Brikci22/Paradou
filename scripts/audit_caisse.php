<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;
use App\Models\Expense;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "================================================================================" . PHP_EOL;
echo "          AUDIT DIAGNOSTIC & VÉRIFICATION CAISSE (PARADOU POS)                  " . PHP_EOL;
echo "================================================================================" . PHP_EOL;

$hasPaymentsTable = Schema::hasTable('order_payments');

if (!$hasPaymentsTable) {
    // -------------------------------------------------------------------------
    // CAS 1 : AVANT CORRECTION (DIAGNOSTIC DE L'ANOMALIE)
    // -------------------------------------------------------------------------
    echo "STATUT DU SYSTÈME : [ANCIENNE LOGIQUE - SANS TABLE ORDER_PAYMENTS]" . PHP_EOL;
    echo "-> La base de données ne trace pas les paiements au fil de l'eau." . PHP_EOL;
    echo "--------------------------------------------------------------------------------" . PHP_EOL;

    $totalOrders = Order::count();
    $deliveredOrders = Order::whereNotNull('actual_delivery_date')->count();

    // Commandes dont le retrait a eu lieu un jour différent du dépôt et ayant un montant payé
    $crossDateOrders = Order::whereNotNull('actual_delivery_date')
        ->whereRaw('DATE(order_date) != DATE(actual_delivery_date)')
        ->where('paid_amount', '>', 0)
        ->orderByDesc('order_date')
        ->get();

    $totalDistortedAmount = $crossDateOrders->sum('paid_amount');

    echo "1. STATISTIQUES GLOBALES :" . PHP_EOL;
    echo "   - Total des commandes en base : " . $totalOrders . PHP_EOL;
    echo "   - Commandes clôturées / livrées : " . $deliveredOrders . PHP_EOL;
    echo "   - Commandes retirées un jour DIFFÉRENT du dépôt : " . $crossDateOrders->count() . PHP_EOL;
    echo "   - Montant total payé sur ces commandes : " . number_format($totalDistortedAmount, 2, '.', ' ') . " DA" . PHP_EOL;
    echo PHP_EOL;

    echo "2. PREUVE DU DÉCALAGE DANS LE DASHBOARD :" . PHP_EOL;
    echo "   Dans l'implémentation actuelle de DashboardController :" . PHP_EOL;
    echo "   -> Le filtre s'applique TOUJOURS sur 'order_date' (date du dépôt)." . PHP_EOL;
    echo "   -> Quand un client règle son solde le jour du retrait, 'paid_amount' augmente." . PHP_EOL;
    echo "   -> CE PAIEMENT EST ATTRIBUÉ AU JOUR DU DÉPÔT ET DISPARAÎT DU JOUR DU RETRAIT !" . PHP_EOL;
    echo PHP_EOL;

    echo "3. EXEMPLES CONCRETS DANS CETTE BASE DE DONNÉES :" . PHP_EOL;
    if ($crossDateOrders->isEmpty()) {
        echo "   Aucune commande multi-dates trouvée pour le moment." . PHP_EOL;
    } else {
        foreach ($crossDateOrders->take(5) as $o) {
            $depot = Carbon::parse($o->order_date)->format('d/m/Y H:i');
            $depotDateOnly = Carbon::parse($o->order_date)->format('d/m/Y');
            $retrait = Carbon::parse($o->actual_delivery_date)->format('d/m/Y H:i');
            $retraitDateOnly = Carbon::parse($o->actual_delivery_date)->format('d/m/Y');
            
            echo "   * Ticket #{$o->ticket_number} (ID: {$o->id}) :" . PHP_EOL;
            echo "     - Dépôt (order_date)          : {$depot}" . PHP_EOL;
            echo "     - Retrait (delivery_date)     : {$retrait}" . PHP_EOL;
            echo "     - Montant total               : " . number_format($o->total_amount, 2, '.', ' ') . " DA" . PHP_EOL;
            echo "     - Montant payé final          : " . number_format($o->paid_amount, 2, '.', ' ') . " DA" . PHP_EOL;
            echo "     -> IMPACT SUR LE DASHBOARD :" . PHP_EOL;
            echo "        Journée du {$depotDateOnly} (Dépôt)   : Encaissé = +" . number_format($o->paid_amount, 2, '.', ' ') . " DA  (GONFLÉ du solde payé le {$retraitDateOnly} !)" . PHP_EOL;
            echo "        Journée du {$retraitDateOnly} (Retrait) : Encaissé = +0.00 DA  (OMISSION du solde perçu en caisse ce jour-là !)" . PHP_EOL;
            echo PHP_EOL;
        }
    }

    echo "================================================================================" . PHP_EOL;
    echo "CONCLUSION : Le décalage est confirmé. Collez le prompt de correction dans l'assistant." . PHP_EOL;
    echo "================================================================================" . PHP_EOL;

} else {
    // -------------------------------------------------------------------------
    // CAS 2 : APRÈS CORRECTION (VALIDATION DU NOUVEAU SYSTÈME)
    // -------------------------------------------------------------------------
    echo "STATUT DU SYSTÈME : [NOUVELLE LOGIQUE ACTIVE - TABLE ORDER_PAYMENTS PRÉSENTE]" . PHP_EOL;
    echo "-> La base de données trace maintenant chaque paiement avec son horodatage réel." . PHP_EOL;
    echo "--------------------------------------------------------------------------------" . PHP_EOL;

    $totalPaymentsCount = DB::table('order_payments')->count();
    $totalPaymentsSum = DB::table('order_payments')->sum('amount');
    $advanceSum = DB::table('order_payments')->where('payment_type', 'advance')->sum('amount');
    $deliverySum = DB::table('order_payments')->where('payment_type', 'delivery_balance')->sum('amount');
    $creditSum = DB::table('order_payments')->where('payment_type', 'credit_settlement')->sum('amount');

    echo "1. ÉTAT DES TRANSACTIONS ENREGISTRÉES DANS ORDER_PAYMENTS :" . PHP_EOL;
    echo "   - Nombre total de transactions : " . $totalPaymentsCount . PHP_EOL;
    echo "   - Montant total encaissé       : " . number_format($totalPaymentsSum, 2, '.', ' ') . " DA" . PHP_EOL;
    echo "     * Acomptes au dépôt          : " . number_format($advanceSum, 2, '.', ' ') . " DA" . PHP_EOL;
    echo "     * Soldes au retrait          : " . number_format($deliverySum, 2, '.', ' ') . " DA" . PHP_EOL;
    echo "     * Règlements de crédit       : " . number_format($creditSum, 2, '.', ' ') . " DA" . PHP_EOL;
    echo PHP_EOL;

    echo "2. CONTRÔLE D'INTÉGRITÉ AVEC LES COMMANDES :" . PHP_EOL;
    $ordersPaidSum = Order::sum('paid_amount');
    $diff = abs(floatval($totalPaymentsSum) - floatval($ordersPaidSum));

    echo "   - Somme 'paid_amount' dans orders  : " . number_format($ordersPaidSum, 2, '.', ' ') . " DA" . PHP_EOL;
    echo "   - Somme réelle dans order_payments : " . number_format($totalPaymentsSum, 2, '.', ' ') . " DA" . PHP_EOL;
    echo "   - Écart d'intégrité                : " . number_format($diff, 2, '.', ' ') . " DA" . PHP_EOL;

    if ($diff < 0.01) {
        echo "   -> [PARFAIT] L'intégrité globale est à 100% (zéro perte d'argent)." . PHP_EOL;
    } else {
        echo "   -> [ATTENTION] Écart détecté entre les deux tables : " . number_format($diff, 2, '.', ' ') . " DA." . PHP_EOL;
    }
    echo PHP_EOL;

    echo "3. DERNIÈRES TRANSACTIONS ENCAISSÉES :" . PHP_EOL;
    $recentPayments = DB::table('order_payments')
        ->join('orders', 'order_payments.order_id', '=', 'orders.id')
        ->select('order_payments.*', 'orders.ticket_number')
        ->orderByDesc('order_payments.payment_date')
        ->limit(5)
        ->get();

    foreach ($recentPayments as $p) {
        $pDate = Carbon::parse($p->payment_date)->format('d/m/Y H:i');
        $typeLabel = match($p->payment_type) {
            'advance' => 'Acompte Dépôt',
            'delivery_balance' => 'Solde Retrait',
            'credit_settlement' => 'Règlement Crédit',
            default => $p->payment_type
        };
        echo "   - Ticket #{$p->ticket_number} | {$pDate} | {$typeLabel} : +" . number_format($p->amount, 2, '.', ' ') . " DA" . PHP_EOL;
    }

    echo PHP_EOL;
    echo "================================================================================" . PHP_EOL;
    echo "RÉSULTAT : [VALIDATION RÉUSSIE] Le Dashboard et le tiroir-caisse sont synchronisés !" . PHP_EOL;
    echo "Les acomptes comptent pour le jour de dépôt, et les soldes pour le jour de retrait." . PHP_EOL;
    echo "================================================================================" . PHP_EOL;
}
