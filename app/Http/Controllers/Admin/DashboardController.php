<?php
/**
 * ============================================================================
 * PARADOU POS - Tableau de Bord & Statistiques Administrateur
 * ----------------------------------------------------------------------------
 * Conçu et développé par : Hadi Brikci
 * Copyright (c) 2026 Hadi Brikci. Tous droits réservés.
 * ============================================================================
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Expense;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Models\StaffLeave;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const SERVICE_COLORS = ['#4f46e5', '#10b981', '#3b82f6', '#f59e0b', '#ec4899', '#8b5cf6'];

    /**
     * Render the admin analytics dashboard.
     */
    public function index(Request $request)
    {
        [$range, $customDate, $startDate, $endDate, $start, $end] = $this->resolveDateRange($request);
        $userId = $request->input('user_id', 'all');
        $segment = $request->input('segment', 'all');

        $users = User::all();
        $selectedActor = $userId !== 'all' ? $users->firstWhere('id', intval($userId)) : null;
        $totalClientsCount = Client::count();

        $coreStats = $segment === 'all'
            ? $this->computeGlobalMetrics($range, $start, $end, $userId, $users)
            : $this->computeSegmentedMetrics($range, $start, $end, $userId, $segment, $users);

        $discountStats = $this->computeDiscountMetrics($start, $end, $userId, $segment, $coreStats['totalNetCA']);
        $creditStats = $this->computeCreditMetrics($start, $end, $userId, $segment);
        $expensesAndLeaves = $this->computeExpensesAndLeaves($start, $end, $userId);

        $usersStats = $coreStats['usersStats'];
        if ($userId === 'all' && !empty($usersStats)) {
            $usersStats = $this->enrichUsersStatsWithPersonalAndLeaves($usersStats, $start, $end);
        }

        $actorDossier = $selectedActor
            ? $this->buildActorDossier($selectedActor, $start, $end)
            : null;

        return view('admin.dashboard', array_merge(
            [
                'range' => $range,
                'customDate' => $customDate,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'userId' => $userId,
                'segment' => $segment,
                'users' => $users,
                'selectedActor' => $selectedActor,
                'actorDossier' => $actorDossier,
                'totalClientsCount' => $totalClientsCount,
                'serviceColors' => self::SERVICE_COLORS,
                'usersStats' => $usersStats,
            ],
            collect($coreStats)->except('usersStats')->all(),
            $discountStats,
            $creditStats,
            $expensesAndLeaves
        ));
    }

    private function resolveDateRange(Request $request): array
    {
        $range = $request->input('range', 'month');
        $customDate = $request->input('custom_date');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $start = now()->startOfMonth();
        $end = now()->endOfDay();

        switch ($range) {
            case 'today':
                $start = now()->startOfDay();
                break;
            case 'custom_date':
            case 'date':
                $range = 'custom_date';
                try {
                    $parsed = !empty($customDate) ? Carbon::parse($customDate) : now();
                } catch (\Exception $e) {
                    $parsed = now();
                    $customDate = $parsed->format('Y-m-d');
                }
                if (empty($customDate)) {
                    $customDate = $parsed->format('Y-m-d');
                }
                $start = $parsed->copy()->startOfDay();
                $end = $parsed->copy()->endOfDay();
                break;
            case 'custom_range':
                $range = 'custom_range';
                if (!empty($startDate) && !empty($endDate)) {
                    try {
                        $start = Carbon::parse($startDate)->startOfDay();
                        $end = Carbon::parse($endDate)->endOfDay();
                        if ($start->gt($end)) {
                            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
                        }
                        break;
                    } catch (\Exception $e) {
                        // Fall through to current month default
                    }
                }
                $startDate = now()->startOfMonth()->format('Y-m-d');
                $endDate = now()->format('Y-m-d');
                $start = now()->startOfMonth();
                break;
            case 'week':
                $start = now()->startOfWeek();
                break;
            case 'month':
                $start = now()->startOfMonth();
                break;
            case 'year':
                $start = now()->startOfYear();
                break;
            case 'all':
                $start = Carbon::parse('2000-01-01 00:00:00');
                $end = Carbon::parse('2050-12-31 23:59:59');
                break;
        }

        return [$range, $customDate, $startDate, $endDate, $start, $end];
    }

    private function applyActorExpenseFilter(Builder $query, string|int $userId): void
    {
        if ($userId !== 'all') {
            $query->where(function ($q) use ($userId) {
                $q->where('beneficiary_user_id', $userId)
                    ->orWhere('user_id', $userId);
            });
        }
    }

    private function matchesSegment(string $serviceCode, string $segment): bool
    {
        return match ($segment) {
            'blanchisserie' => $serviceCode === 'blanchisserie',
            'teinture' => $serviceCode === 'teinture',
            'others' => $serviceCode !== 'blanchisserie' && $serviceCode !== 'teinture',
            default => true,
        };
    }

    private function applySegmentFilter(Builder $query, string $segment): void
    {
        if ($segment === 'all') {
            return;
        }

        $query->whereHas('orderItems.service', function ($q) use ($segment) {
            if ($segment === 'blanchisserie') {
                $q->where('code', 'blanchisserie');
            } elseif ($segment === 'teinture') {
                $q->where('code', 'teinture');
            } else {
                $q->where('code', '!=', 'blanchisserie')->where('code', '!=', 'teinture');
            }
        });
    }

    private function computeGlobalMetrics(string $range, Carbon $start, Carbon $end, string|int $userId, Collection $users): array
    {
        $orderQuery = Order::whereBetween('order_date', [$start, $end]);
        $expenseQuery = Expense::whereBetween('expense_date', [$start, $end]);
        $paymentQuery = OrderPayment::whereBetween('payment_date', [$start, $end]);

        if ($userId !== 'all') {
            $orderQuery->where('user_id', $userId);
            $paymentQuery->where('user_id', $userId);
            $this->applyActorExpenseFilter($expenseQuery, $userId);
        }

        $totalNetCA = (clone $orderQuery)->sum('total_amount');
        $totalCollected = (clone $paymentQuery)->sum('amount');
        $totalBalance = (clone $orderQuery)->sum('balance_amount');
        $totalExpenses = (clone $expenseQuery)->sum('amount');
        $netProfit = $totalCollected - $totalExpenses;
        $totalOrdersCount = (clone $orderQuery)->count();

        $servicesBreakdown = OrderItem::whereHas('order', function ($query) use ($start, $end, $userId) {
            $query->whereBetween('order_date', [$start, $end]);
            if ($userId !== 'all') {
                $query->where('user_id', $userId);
            }
        })
            ->select('service_id', DB::raw('SUM(quantity) as qty'), DB::raw('SUM(total_price) as revenue'))
            ->groupBy('service_id')
            ->with('service')
            ->get();

        $serviceLabels = $servicesBreakdown->map(fn ($sb) => $sb->service->name)->all();
        $serviceRevenues = $servicesBreakdown->map(fn ($sb) => floatval($sb->revenue))->all();

        $topClientsQuery = Order::whereBetween('order_date', [$start, $end]);
        if ($userId !== 'all') {
            $topClientsQuery->where('user_id', $userId);
        }
        $topClients = $topClientsQuery
            ->select('client_id', DB::raw('SUM(total_amount) as total_spent'), DB::raw('COUNT(id) as tickets_count'))
            ->groupBy('client_id')
            ->orderByDesc('total_spent')
            ->limit(5)
            ->with('client')
            ->get();

        [$trendLabels, $trendData] = $this->computeSalesTrend($range, $start, $end, $userId);

        $usersStats = $userId === 'all'
            ? $this->computeGlobalUsersStats($start, $end, $users)
            : [];

        return compact(
            'totalNetCA',
            'totalCollected',
            'totalBalance',
            'totalExpenses',
            'netProfit',
            'totalOrdersCount',
            'servicesBreakdown',
            'topClients',
            'serviceLabels',
            'serviceRevenues',
            'trendLabels',
            'trendData',
            'usersStats'
        );
    }

    private function computeSalesTrend(string $range, Carbon $start, Carbon $end, string|int $userId): array
    {
        $trendLabels = [];
        $trendData = [];
        $trendQuery = Order::whereBetween('order_date', [$start, $end]);
        if ($userId !== 'all') {
            $trendQuery->where('user_id', $userId);
        }

        $isSqlite = DB::connection()->getDriverName() === 'sqlite';

        if ($range === 'today' || $range === 'custom_date') {
            $hourExpr = $isSqlite ? "strftime('%H:00', order_date)" : 'DATE_FORMAT(order_date, "%H:00")';
            $rows = (clone $trendQuery)
                ->select(DB::raw("{$hourExpr} as hour_slot"), DB::raw('SUM(total_amount) as total'))
                ->groupBy('hour_slot')
                ->orderBy('hour_slot')
                ->get();

            foreach ($rows as $row) {
                $trendLabels[] = $row->hour_slot;
                $trendData[] = floatval($row->total);
            }
        } elseif ($range === 'week' || $range === 'month' || ($range === 'custom_range' && $start->diffInDays($end) <= 62)) {
            $rows = (clone $trendQuery)
                ->select(DB::raw('DATE(order_date) as date'), DB::raw('SUM(total_amount) as total'))
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            foreach ($rows as $row) {
                $trendLabels[] = Carbon::parse($row->date)->format('d/m');
                $trendData[] = floatval($row->total);
            }
        } else {
            $monthExpr = $isSqlite ? "strftime('%Y-%m', order_date)" : 'DATE_FORMAT(order_date, "%Y-%m")';
            $rows = (clone $trendQuery)
                ->select(DB::raw("{$monthExpr} as month"), DB::raw('SUM(total_amount) as total'))
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            foreach ($rows as $row) {
                $trendLabels[] = Carbon::parse($row->month . '-01')->format('M Y');
                $trendData[] = floatval($row->total);
            }
        }

        return [$trendLabels, $trendData];
    }

    private function computeGlobalUsersStats(Carbon $start, Carbon $end, Collection $users): array
    {
        $orderSums = Order::whereBetween('order_date', [$start, $end])
            ->select('user_id', DB::raw('SUM(total_amount) as ca'), DB::raw('COUNT(id) as tickets'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $paymentSums = OrderPayment::whereBetween('payment_date', [$start, $end])
            ->select('user_id', DB::raw('SUM(amount) as collected'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $expenseSums = Expense::whereBetween('expense_date', [$start, $end])
            ->select(DB::raw('COALESCE(beneficiary_user_id, user_id) as actor_id'), DB::raw('SUM(amount) as expenses'))
            ->groupBy('actor_id')
            ->get()
            ->keyBy('actor_id');

        $creditSums = Order::whereIn('status', ['delivered', 'partially_delivered'])
            ->where('balance_amount', '>', 0)
            ->whereBetween('order_date', [$start, $end])
            ->select('user_id', DB::raw('SUM(balance_amount) as credit'), DB::raw('COUNT(id) as credit_tickets'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $discountSums = Order::whereBetween('order_date', [$start, $end])
            ->select('user_id', DB::raw('SUM(discount_amount) as discounts'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $usersStats = [];
        foreach ($users as $u) {
            $uOrder = $orderSums->get($u->id);
            $uPayment = $paymentSums->get($u->id);
            $uExpense = $expenseSums->get($u->id);
            $uCredit = $creditSums->get($u->id);
            $uDiscount = $discountSums->get($u->id);

            $collected = $uPayment ? floatval($uPayment->collected) : 0;
            $expenses = $uExpense ? floatval($uExpense->expenses) : 0;

            $usersStats[] = [
                'user' => $u,
                'ca' => $uOrder ? floatval($uOrder->ca) : 0,
                'collected' => $collected,
                'expenses' => $expenses,
                'credit' => $uCredit ? floatval($uCredit->credit) : 0,
                'credit_tickets' => $uCredit ? intval($uCredit->credit_tickets) : 0,
                'discounts' => $uDiscount ? floatval($uDiscount->discounts) : 0,
                'profit' => floatval($collected - $expenses),
                'tickets' => $uOrder ? intval($uOrder->tickets) : 0,
            ];
        }

        return $usersStats;
    }

    private function computeSegmentedMetrics(string $range, Carbon $start, Carbon $end, string|int $userId, string $segment, Collection $users): array
    {
        $orders = Order::whereBetween('order_date', [$start, $end])
            ->when($userId !== 'all', fn ($query) => $query->where('user_id', $userId))
            ->orderBy('order_date')
            ->with(['orderItems.service', 'client', 'user'])
            ->get();

        $totalNetCA = 0;
        $totalCollected = 0;
        $totalBalance = 0;
        $totalOrdersCount = 0;

        $servicesBreakdownTemp = [];
        $topClientsTemp = [];
        $trendTemp = [];
        $usersStatsTemp = [];

        foreach ($orders as $order) {
            $orderSubtotal = $order->orderItems->sum(fn ($item) => floatval($item->total_price));
            if ($orderSubtotal <= 0) {
                continue;
            }

            $netRatio = floatval($order->total_amount) / $orderSubtotal;
            $paidRatio = floatval($order->paid_amount) / $orderSubtotal;
            $balanceRatio = floatval($order->balance_amount) / $orderSubtotal;

            $matchingItems = $order->orderItems->filter(
                fn ($item) => $this->matchesSegment((string) $item->service->code, $segment)
            );

            if ($matchingItems->isEmpty()) {
                continue;
            }

            $totalOrdersCount++;
            $isCreditOrder = $order->isCredit();

            if ($range === 'today' || $range === 'custom_date') {
                $trendKey = $order->order_date->format('H:00');
            } elseif ($range === 'week' || $range === 'month' || ($range === 'custom_range' && $start->diffInDays($end) <= 62)) {
                $trendKey = $order->order_date->format('d/m');
            } else {
                $trendKey = $order->order_date->format('M Y');
            }
            $trendTemp[$trendKey] = $trendTemp[$trendKey] ?? 0;

            if (!isset($topClientsTemp[$order->client_id])) {
                $topClientsTemp[$order->client_id] = [
                    'client_id' => $order->client_id,
                    'total_spent' => 0,
                    'tickets_count' => 0,
                    'client' => $order->client,
                ];
            }
            $topClientsTemp[$order->client_id]['tickets_count']++;

            if ($userId === 'all') {
                if (!isset($usersStatsTemp[$order->user_id])) {
                    $usersStatsTemp[$order->user_id] = [
                        'user' => $order->user,
                        'ca' => 0,
                        'collected' => 0,
                        'expenses' => null,
                        'credit' => 0,
                        'credit_tickets' => 0,
                        'profit' => null,
                        'tickets' => 0,
                    ];
                }
                $usersStatsTemp[$order->user_id]['tickets']++;
                if ($isCreditOrder) {
                    $usersStatsTemp[$order->user_id]['credit_tickets']++;
                }
            }

            foreach ($matchingItems as $item) {
                $itemPrice = floatval($item->total_price);
                $itemNetCA = $itemPrice * $netRatio;
                $itemCollected = $itemPrice * $paidRatio;
                $itemBalance = $itemPrice * $balanceRatio;

                $totalNetCA += $itemNetCA;
                $totalCollected += $itemCollected;
                $totalBalance += $itemBalance;
                $trendTemp[$trendKey] += $itemNetCA;
                $topClientsTemp[$order->client_id]['total_spent'] += $itemNetCA;

                if (!isset($servicesBreakdownTemp[$item->service_id])) {
                    $servicesBreakdownTemp[$item->service_id] = [
                        'service_id' => $item->service_id,
                        'qty' => 0,
                        'revenue' => 0,
                        'service' => $item->service,
                    ];
                }
                $servicesBreakdownTemp[$item->service_id]['qty'] += floatval($item->quantity);
                $servicesBreakdownTemp[$item->service_id]['revenue'] += $itemNetCA;

                if ($userId === 'all') {
                    $usersStatsTemp[$order->user_id]['ca'] += $itemNetCA;
                    $usersStatsTemp[$order->user_id]['collected'] += $itemCollected;
                    if ($isCreditOrder) {
                        $usersStatsTemp[$order->user_id]['credit'] += $itemBalance;
                    }
                }
            }
        }

        $servicesBreakdown = collect(array_values($servicesBreakdownTemp))->map(fn ($item) => (object) $item);
        $serviceLabels = $servicesBreakdown->map(fn ($sb) => $sb->service->name)->all();
        $serviceRevenues = $servicesBreakdown->map(fn ($sb) => floatval($sb->revenue))->all();
        $topClients = collect(array_values($topClientsTemp))->sortByDesc('total_spent')->take(5)->map(fn ($item) => (object) $item);

        $usersStats = [];
        if ($userId === 'all') {
            foreach ($users as $u) {
                $usersStats[] = $usersStatsTemp[$u->id] ?? [
                    'user' => $u,
                    'ca' => 0,
                    'collected' => 0,
                    'expenses' => null,
                    'credit' => 0,
                    'credit_tickets' => 0,
                    'profit' => null,
                    'tickets' => 0,
                ];
            }
        }

        return [
            'totalNetCA' => $totalNetCA,
            'totalCollected' => $totalCollected,
            'totalBalance' => $totalBalance,
            'totalExpenses' => null,
            'netProfit' => null,
            'totalOrdersCount' => $totalOrdersCount,
            'servicesBreakdown' => $servicesBreakdown,
            'topClients' => $topClients,
            'serviceLabels' => $serviceLabels,
            'serviceRevenues' => $serviceRevenues,
            'trendLabels' => array_keys($trendTemp),
            'trendData' => array_values($trendTemp),
            'usersStats' => $usersStats,
        ];
    }

    private function computeDiscountMetrics(Carbon $start, Carbon $end, string|int $userId, string $segment, float $totalNetCA): array
    {
        $query = Order::whereBetween('order_date', [$start, $end]);
        $this->applySegmentFilter($query, $segment);
        if ($userId !== 'all') {
            $query->where('user_id', $userId);
        }

        $totalDiscountedTickets = (clone $query)->where('discount_amount', '>', 0)->count();
        $totalDiscountAmount = floatval((clone $query)->sum('discount_amount'));
        $totalGrossCA = $totalNetCA + $totalDiscountAmount;
        $averageDiscountPercent = $totalGrossCA > 0 ? ($totalDiscountAmount / $totalGrossCA) * 100 : 0;

        $dailyDiscountsRaw = (clone $query)
            ->select(
                DB::raw('DATE(order_date) as date_only'),
                DB::raw('COUNT(CASE WHEN discount_amount > 0 THEN 1 END) as discount_count'),
                DB::raw('SUM(discount_amount) as discount_sum'),
                DB::raw('SUM(total_amount + discount_amount) as gross_sum')
            )
            ->groupBy('date_only')
            ->orderByDesc('date_only')
            ->get();

        $dailyDiscounts = [];
        foreach ($dailyDiscountsRaw as $dd) {
            $gross = floatval($dd->gross_sum);
            $sum = floatval($dd->discount_sum);
            $dailyDiscounts[] = (object) [
                'date' => Carbon::parse($dd->date_only)->format('d/m/Y'),
                'count' => intval($dd->discount_count),
                'amount' => $sum,
                'percentage' => $gross > 0 ? ($sum / $gross) * 100 : 0,
            ];
        }

        return compact('totalDiscountedTickets', 'totalDiscountAmount', 'averageDiscountPercent', 'dailyDiscounts');
    }

    private function computeCreditMetrics(Carbon $start, Carbon $end, string|int $userId, string $segment): array
    {
        $creditQuery = Order::whereIn('status', ['delivered', 'partially_delivered'])
            ->where('balance_amount', '>', 0)
            ->whereBetween('order_date', [$start, $end]);
        $this->applySegmentFilter($creditQuery, $segment);
        if ($userId !== 'all') {
            $creditQuery->where('user_id', $userId);
        }

        $totalCreditTickets = (clone $creditQuery)->count();
        $totalCreditAmount = floatval((clone $creditQuery)->sum('balance_amount'));
        $totalCreditOrderTotal = floatval((clone $creditQuery)->sum('total_amount'));
        $totalCreditPaid = floatval((clone $creditQuery)->sum('paid_amount'));

        $creditOrders = (clone $creditQuery)
            ->with(['client', 'user'])
            ->orderByDesc('order_date')
            ->limit(50)
            ->get();

        $topCreditClients = (clone $creditQuery)
            ->select('client_id', DB::raw('SUM(balance_amount) as total_debt'), DB::raw('COUNT(id) as tickets_count'))
            ->groupBy('client_id')
            ->orderByDesc('total_debt')
            ->limit(5)
            ->with('client')
            ->get();

        $globalCreditQuery = Order::whereIn('status', ['delivered', 'partially_delivered'])
            ->where('balance_amount', '>', 0);
        if ($userId !== 'all') {
            $globalCreditQuery->where('user_id', $userId);
        }

        return [
            'totalCreditTickets' => $totalCreditTickets,
            'totalCreditAmount' => $totalCreditAmount,
            'totalCreditOrderTotal' => $totalCreditOrderTotal,
            'totalCreditPaid' => $totalCreditPaid,
            'creditOrders' => $creditOrders,
            'topCreditClients' => $topCreditClients,
            'globalOutstandingCredit' => floatval((clone $globalCreditQuery)->sum('balance_amount')),
            'globalOutstandingTickets' => (clone $globalCreditQuery)->count(),
        ];
    }

    private function computeExpensesAndLeaves(Carbon $start, Carbon $end, string|int $userId): array
    {
        $expensesQuery = Expense::whereBetween('expense_date', [$start, $end]);
        $this->applyActorExpenseFilter($expensesQuery, $userId);

        $periodExpenses = (clone $expensesQuery)
            ->with(['user', 'beneficiary'])
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->limit(50)
            ->get();

        $expensesCount = (clone $expensesQuery)->count();
        $expensesSum = floatval((clone $expensesQuery)->sum('amount'));

        $expensesByCategory = (clone $expensesQuery)
            ->select('category', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $leavesQuery = StaffLeave::with(['user', 'recorder'])
            ->whereDate('start_date', '<=', $end->toDateString())
            ->whereDate('end_date', '>=', $start->toDateString());
        if ($userId !== 'all') {
            $leavesQuery->where('user_id', $userId);
        }

        return [
            'periodExpenses' => $periodExpenses,
            'expensesCount' => $expensesCount,
            'expensesSum' => $expensesSum,
            'expensesByCategory' => $expensesByCategory,
            'periodLeaves' => (clone $leavesQuery)->orderByDesc('start_date')->orderByDesc('id')->limit(50)->get(),
            'leavesCount' => (clone $leavesQuery)->count(),
            'totalLeaveDays' => floatval((clone $leavesQuery)->sum('days_count')),
            'leavesByType' => (clone $leavesQuery)
                ->select('type', DB::raw('SUM(days_count) as total_days'), DB::raw('COUNT(*) as count'))
                ->groupBy('type')
                ->orderByDesc('total_days')
                ->get(),
        ];
    }

    private function enrichUsersStatsWithPersonalAndLeaves(array $usersStats, Carbon $start, Carbon $end): array
    {
        $allPeriodExpenses = Expense::whereBetween('expense_date', [$start, $end])
            ->get(['id', 'user_id', 'beneficiary_user_id', 'category', 'amount']);

        $personalByActor = [];
        $advancesByActor = [];
        foreach ($allPeriodExpenses as $exp) {
            $targetId = $exp->beneficiary_user_id ?: ($exp->isStaffPersonalCharge() ? $exp->user_id : null);
            if (!$targetId) {
                continue;
            }
            $amt = floatval($exp->amount);
            $personalByActor[$targetId] = ($personalByActor[$targetId] ?? 0) + $amt;
            if (str_contains(mb_strtolower((string) $exp->category), 'avance')) {
                $advancesByActor[$targetId] = ($advancesByActor[$targetId] ?? 0) + $amt;
            }
        }

        $leaveSums = StaffLeave::whereDate('start_date', '<=', $end->toDateString())
            ->whereDate('end_date', '>=', $start->toDateString())
            ->select('user_id', DB::raw('SUM(days_count) as total_days'), DB::raw('COUNT(*) as entries_count'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        foreach ($usersStats as &$stat) {
            $uid = $stat['user']->id;
            $uLeave = $leaveSums->get($uid);
            $stat['personal_charges'] = $personalByActor[$uid] ?? 0;
            $stat['advances'] = $advancesByActor[$uid] ?? 0;
            $stat['leave_days'] = $uLeave ? floatval($uLeave->total_days) : 0;
            $stat['leaves_count'] = $uLeave ? intval($uLeave->entries_count) : 0;
            $stat['discounts'] = $stat['discounts'] ?? 0;
        }
        unset($stat);

        return $usersStats;
    }

    private function buildActorDossier(User $selectedActor, Carbon $start, Carbon $end): array
    {
        $periodExpensesQuery = Expense::whereBetween('expense_date', [$start, $end]);
        $this->applyActorExpenseFilter($periodExpensesQuery, $selectedActor->id);

        $advancesAmount = 0;
        $advancesCount = 0;
        $salariesAmount = 0;
        $salariesCount = 0;
        $otherBeneficiaryAmount = 0;
        $recordedStoreAmount = 0;
        $recordedStoreCount = 0;

        foreach ($periodExpensesQuery->get() as $exp) {
            $amt = floatval($exp->amount);
            $cat = mb_strtolower((string) $exp->category);
            $isPersonalForActor = intval($exp->beneficiary_user_id) === $selectedActor->id
                || (is_null($exp->beneficiary_user_id) && intval($exp->user_id) === $selectedActor->id && $exp->isStaffPersonalCharge());

            if ($isPersonalForActor) {
                if (str_contains($cat, 'avance')) {
                    $advancesAmount += $amt;
                    $advancesCount++;
                } elseif (str_contains($cat, 'salaire')) {
                    $salariesAmount += $amt;
                    $salariesCount++;
                } else {
                    $otherBeneficiaryAmount += $amt;
                }
            } else {
                $recordedStoreAmount += $amt;
                $recordedStoreCount++;
            }
        }

        $actorPaymentBase = OrderPayment::whereBetween('payment_date', [$start, $end])
            ->where('user_id', $selectedActor->id);

        $allTimePersonalExpenses = Expense::where(function ($q) use ($selectedActor) {
            $q->where('beneficiary_user_id', $selectedActor->id)
                ->orWhere(function ($sub) use ($selectedActor) {
                    $sub->whereNull('beneficiary_user_id')
                        ->where('user_id', $selectedActor->id);
                });
        })->get();

        $allTimeAdvancesAndSalaries = 0;
        foreach ($allTimePersonalExpenses as $exp) {
            if (intval($exp->beneficiary_user_id) === $selectedActor->id || $exp->isStaffPersonalCharge()) {
                $allTimeAdvancesAndSalaries += floatval($exp->amount);
            }
        }

        return [
            'user' => $selectedActor,
            'advances_amount' => $advancesAmount,
            'advances_count' => $advancesCount,
            'salaries_amount' => $salariesAmount,
            'salaries_count' => $salariesCount,
            'other_beneficiary_amount' => $otherBeneficiaryAmount,
            'personal_total' => $advancesAmount + $salariesAmount + $otherBeneficiaryAmount,
            'recorded_store_amount' => $recordedStoreAmount,
            'recorded_store_count' => $recordedStoreCount,
            'payments_count' => (clone $actorPaymentBase)->count(),
            'credit_settlements_amount' => floatval((clone $actorPaymentBase)->where('payment_type', 'credit_settlement')->sum('amount')),
            'credit_settlements_count' => (clone $actorPaymentBase)->where('payment_type', 'credit_settlement')->count(),
            'recent_orders' => Order::whereBetween('order_date', [$start, $end])
                ->where('user_id', $selectedActor->id)
                ->with(['client'])
                ->orderByDesc('order_date')
                ->limit(25)
                ->get(),
            'recent_payments' => (clone $actorPaymentBase)
                ->with(['order.client'])
                ->orderByDesc('payment_date')
                ->limit(25)
                ->get(),
            'all_time_advances_salaries' => $allTimeAdvancesAndSalaries,
            'all_time_leave_days' => floatval(StaffLeave::where('user_id', $selectedActor->id)->sum('days_count')),
        ];
    }
}
