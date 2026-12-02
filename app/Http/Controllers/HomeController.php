<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductionOrder;
use App\Models\QualityInspection;
use App\Models\SalesOrder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'balance_period' => ['nullable', Rule::in(['monthly', 'last_year'])],
            'income_period' => ['nullable', Rule::in(['today', 'weekly', 'monthly'])],
        ]);

        $now = now();
        $balancePeriod = $filters['balance_period'] ?? 'monthly';
        $incomePeriod = $filters['income_period'] ?? 'weekly';
        $balanceYear = $balancePeriod === 'last_year' ? $now->year - 1 : $now->year;

        $rawMaterialStocks = DB::table('inventory_stocks')
            ->join('materials', 'materials.id', '=', 'inventory_stocks.material_id')
            ->whereNull('materials.deleted_at')
            ->select('materials.unit')
            ->selectRaw('SUM(inventory_stocks.quantity - inventory_stocks.reserved_qty) AS available')
            ->groupBy('materials.unit')
            ->orderBy('materials.unit')
            ->get()
            ->map(fn (object $stock): string => $this->formatQuantity((float) $stock->available).' '.$stock->unit)
            ->implode(', ');

        if ($rawMaterialStocks === '') {
            $rawMaterialStocks = '0';
        }

        $finishedGoodsStock = DB::table('inventory_stocks')
            ->join('product_variants', 'product_variants.id', '=', 'inventory_stocks.product_variant_id')
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->where('product_variants.status', 'active')
            ->whereNull('products.deleted_at')
            ->sum(DB::raw('inventory_stocks.quantity - inventory_stocks.reserved_qty'));

        $accountsReceivable = $this->outstandingBalance('sales_orders');
        $accountsPayable = $this->outstandingBalance('purchase_orders');
        $averageBalance = ($accountsReceivable + $accountsPayable) / 2;

        $balanceChart = $this->makeChart(
            array_map(
                fn (int $month): string => Carbon::create($balanceYear, $month, 1)->format('M'),
                range(1, 12),
            ),
            $this->monthlyBalances('purchase_orders', 'order_date', $balanceYear),
            $this->monthlyBalances('sales_orders', 'order_date', $balanceYear),
            27,
        );

        $incomeChart = $this->incomeChart($incomePeriod, $now);
        $salesSummary = $this->salesSummary($now);
        $paymentSummary = $this->paymentSummary($now->copy()->subDays(6)->startOfDay());

        $salesOrderCount = SalesOrder::query()
            ->where('status', '!=', 'cancelled')
            ->count();
        $productCount = Product::query()->count();
        $inspectionCount = QualityInspection::query()->count();

        $listingSummary = [
            'categories' => DB::table('categories')->whereNull('deleted_at')->count(),
            'total' => $productCount,
            'claimed' => SalesOrder::query()->whereIn('status', ['shipped', 'delivered'])->count(),
            'reported' => $inspectionCount,
        ];

        $overview = [
            [
                'label' => 'Active Listings',
                'percentage' => $this->percentage(Product::query()->where('status', 'active')->count(), $productCount),
                'color' => '#4b8cf5',
            ],
            [
                'label' => 'Claimed Listings',
                'percentage' => $this->percentage(
                    SalesOrder::query()->whereIn('status', ['shipped', 'delivered'])->count(),
                    $salesOrderCount,
                ),
                'color' => '#a16dca',
            ],
            [
                'label' => 'Reported Listings',
                'percentage' => $this->percentage(
                    QualityInspection::query()->where('rejected_qty', '>', 0)->count(),
                    $inspectionCount,
                ),
                'color' => '#4b8cf5',
            ],
            [
                'label' => 'Pending Listings',
                'percentage' => $this->percentage(
                    SalesOrder::query()->where('status', 'pending')->count(),
                    $salesOrderCount,
                ),
                'color' => '#a16dca',
            ],
        ];

        $roleCounts = DB::table('roles')
            ->leftJoin('model_has_roles', function (JoinClause $join): void {
                $join->on('roles.id', '=', 'model_has_roles.role_id')
                    ->where('model_has_roles.model_type', User::class);
            })
            ->select('roles.name')
            ->selectRaw('COUNT(DISTINCT model_has_roles.model_id) AS user_count')
            ->groupBy('roles.id', 'roles.name')
            ->orderByDesc('user_count')
            ->limit(3)
            ->get();

        $monthStart = $now->copy()->startOfMonth()->toDateString();
        $monthEnd = $now->copy()->endOfMonth()->toDateString();
        $categoryRevenue = DB::table('sale_order_items')
            ->join('sales_orders', 'sales_orders.id', '=', 'sale_order_items.sales_order_id')
            ->join('product_variants', 'product_variants.id', '=', 'sale_order_items.product_variant_id')
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->where('sales_orders.status', '!=', 'cancelled')
            ->whereBetween('sales_orders.order_date', [$monthStart, $monthEnd])
            ->selectRaw("COALESCE(products.category, 'Uncategorized') AS category")
            ->selectRaw('SUM(sale_order_items.line_total) AS revenue')
            ->groupBy('products.category')
            ->orderByDesc('revenue')
            ->get();

        $revenueTotal = (float) $categoryRevenue->sum('revenue');
        $topCategory = $categoryRevenue->first();
        $primaryCategoryRevenue = (float) ($topCategory->revenue ?? 0);
        $primaryCategoryPercentage = $this->percentage($primaryCategoryRevenue, $revenueTotal);
        $secondaryCategoryPercentage = $revenueTotal > 0 ? 100 - $primaryCategoryPercentage : 0;

        $incomePercentage = $salesSummary['total'] > 0
            ? $this->percentage($salesSummary['paid'], $salesSummary['total'])
            : 0;
        $expensePercentage = $salesSummary['purchase_total'] > 0
            ? $this->percentage($salesSummary['purchase_paid'], $salesSummary['purchase_total'])
            : 0;

        return view('welcome', [
            'rawMaterialStocks' => $rawMaterialStocks,
            'finishedGoodsStock' => $this->formatQuantity((float) $finishedGoodsStock, 0),
            'activeProductionOrders' => ProductionOrder::query()->where('status', 'in_progress')->count(),
            'pendingBuyerOrders' => SalesOrder::query()->where('status', 'pending')->count(),
            'accountsReceivable' => $accountsReceivable,
            'accountsPayable' => $accountsPayable,
            'averageBalance' => $averageBalance,
            'balancePeriod' => $balancePeriod,
            'balanceChart' => $balanceChart,
            'incomePeriod' => $incomePeriod,
            'incomeChart' => $incomeChart,
            'salesSummary' => $salesSummary,
            'paymentSummary' => $paymentSummary,
            'listingSummary' => $listingSummary,
            'overview' => $overview,
            'roleCounts' => $roleCounts,
            'revenueTotal' => $revenueTotal,
            'primaryCategoryName' => $topCategory->category ?? 'No sales',
            'secondaryCategoryName' => 'Other',
            'primaryCategoryPercentage' => $primaryCategoryPercentage,
            'secondaryCategoryPercentage' => $secondaryCategoryPercentage,
            'incomePercentage' => $incomePercentage,
            'expensePercentage' => $expensePercentage,
            'incomeBalance' => max(0, $salesSummary['total'] - $salesSummary['paid']),
            'expenseBalance' => $accountsPayable,
            'customers' => Customer::query()->latest('created_at')->limit(4)->get([
                'customer_name',
                'customer_type',
                'email',
            ]),
        ]);
    }

    /**
     * @return array{labels: array<int, string>, bars: array<int, array{x: float, y: float, height: float}>, line: string, ticks: array<int, array{y: float, value: string}>}
     */
    private function makeChart(array $labels, array $barValues, array $lineValues, int $barWidth): array
    {
        $maximum = max(array_merge($barValues, $lineValues, [1]));
        $step = max(1, (int) ceil($maximum / 4));
        $scale = $step * 4;
        $plotTop = 35;
        $plotBottom = 215;
        $plotHeight = $plotBottom - $plotTop;
        $plotLeft = 60;
        $plotRight = 636;
        $gap = count($labels) > 1 ? ($plotRight - $plotLeft) / (count($labels) - 1) : 0;
        $bars = [];
        $linePoints = [];

        foreach ($labels as $index => $label) {
            $x = $plotLeft + ($gap * $index);
            $barHeight = ($barValues[$index] / $scale) * $plotHeight;
            $lineY = $plotBottom - (($lineValues[$index] / $scale) * $plotHeight);

            $bars[] = [
                'x' => $x - ($barWidth / 2),
                'y' => $plotBottom - $barHeight,
                'height' => $barHeight,
            ];
            $linePoints[] = number_format($x, 1, '.', '').','.number_format($lineY, 1, '.', '');
        }

        $ticks = [];
        for ($tick = 4; $tick >= 0; $tick--) {
            $ticks[] = [
                'y' => $plotTop + ((4 - $tick) * ($plotHeight / 4)),
                'value' => number_format($step * $tick),
            ];
        }

        return [
            'labels' => $labels,
            'bars' => $bars,
            'line' => implode(' ', $linePoints),
            'ticks' => $ticks,
        ];
    }

    private function outstandingBalance(string $table): float
    {
        return (float) DB::table($table)
            ->where('status', '!=', 'cancelled')
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN total_amount > paid_amount THEN total_amount - paid_amount ELSE 0 END), 0) AS balance',
            )
            ->value('balance');
    }

    /**
     * @return array<int, float>
     */
    private function monthlyBalances(string $table, string $dateColumn, int $year): array
    {
        $monthExpression = $this->datePartExpression($dateColumn, 'month');

        $monthlyBalances = DB::table($table)
            ->where('status', '!=', 'cancelled')
            ->whereYear($dateColumn, $year)
            ->selectRaw("$monthExpression AS month")
            ->selectRaw(
                'SUM(CASE WHEN total_amount > paid_amount THEN total_amount - paid_amount ELSE 0 END) AS balance',
            )
            ->groupBy('month')
            ->pluck('balance', 'month');

        $balances = [];
        for ($month = 1; $month <= 12; $month++) {
            $balances[] = (float) ($monthlyBalances[$month] ?? 0);
        }

        return $balances;
    }

    /**
     * @return array{labels: array<int, string>, bars: array<int, array{x: float, y: float, height: float}>, line: string, ticks: array<int, array{y: float, value: string}>, title: string}
     */
    private function incomeChart(string $period, Carbon $now): array
    {
        if ($period === 'today') {
            $start = $now->copy()->startOfDay();
            $previousStart = $start->copy()->subDay();
            $currentTotals = $this->groupedSalesTotals($start, $now->copy()->endOfDay(), 'hour');
            $previousTotals = $this->groupedSalesTotals(
                $previousStart,
                $start->copy()->subSecond(),
                'hour',
            );
            $labels = [];
            $currentValues = [];
            $previousValues = [];

            for ($hour = 0; $hour < 24; $hour += 2) {
                $labels[] = str_pad((string) $hour, 2, '0', STR_PAD_LEFT);
                $currentValues[] = (float) ($currentTotals[$hour] ?? 0) + (float) ($currentTotals[$hour + 1] ?? 0);
                $previousValues[] = (float) ($previousTotals[$hour] ?? 0) + (float) ($previousTotals[$hour + 1] ?? 0);
            }
        } elseif ($period === 'weekly') {
            $currentStart = $now->copy()->startOfWeek()->subWeeks(11);
            $currentEnd = $now->copy()->endOfWeek();
            $previousStart = $currentStart->copy()->subWeeks(12);
            $previousEnd = $currentStart->copy()->subSecond();
            $currentTotals = $this->weeklySalesTotals($currentStart, $currentEnd);
            $previousTotals = $this->weeklySalesTotals($previousStart, $previousEnd);
            $labels = [];
            $currentValues = [];
            $previousValues = [];

            for ($week = 0; $week < 12; $week++) {
                $weekStart = $currentStart->copy()->addWeeks($week);
                $previousWeekStart = $previousStart->copy()->addWeeks($week);
                $labels[] = $weekStart->format('M j');
                $currentValues[] = (float) ($currentTotals[$weekStart->toDateString()] ?? 0);
                $previousValues[] = (float) ($previousTotals[$previousWeekStart->toDateString()] ?? 0);
            }
        } else {
            $currentStart = $now->copy()->startOfYear();
            $previousStart = $currentStart->copy()->subYear();
            $currentTotals = $this->groupedSalesTotals($currentStart, $now->copy()->endOfYear(), 'month');
            $previousTotals = $this->groupedSalesTotals(
                $previousStart,
                $currentStart->copy()->subSecond(),
                'month',
            );
            $labels = [];
            $currentValues = [];
            $previousValues = [];

            for ($month = 1; $month <= 12; $month++) {
                $labels[] = Carbon::create($now->year, $month, 1)->format('M');
                $currentValues[] = (float) ($currentTotals[$month] ?? 0);
                $previousValues[] = (float) ($previousTotals[$month] ?? 0);
            }
        }

        $chart = $this->makeChart($labels, $currentValues, $previousValues, 12);
        $chart['title'] = match ($period) {
            'today' => 'Income stats for '.$now->format('F j, Y'),
            'weekly' => 'Income stats for the last 12 weeks',
            default => 'Monthly Income stats for '.$now->format('F Y'),
        };

        return $chart;
    }

    /**
     * @return array<int|string, float>
     */
    private function groupedSalesTotals(Carbon $start, Carbon $end, string $period): array
    {
        $expression = $period === 'date'
            ? 'DATE(created_at)'
            : $this->datePartExpression('created_at', $period);

        return SalesOrder::query()
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw("$expression AS bucket")
            ->selectRaw('SUM(total_amount) AS amount')
            ->groupBy('bucket')
            ->pluck('amount', 'bucket')
            ->all();
    }

    /**
     * @return array<string, float>
     */
    private function weeklySalesTotals(Carbon $start, Carbon $end): array
    {
        $dailyTotals = $this->groupedSalesTotals($start, $end, 'date');
        $weeklyTotals = [];

        foreach ($dailyTotals as $date => $amount) {
            $weekStart = Carbon::parse($date)->startOfWeek()->toDateString();
            $weeklyTotals[$weekStart] = ($weeklyTotals[$weekStart] ?? 0) + (float) $amount;
        }

        return $weeklyTotals;
    }

    private function datePartExpression(string $column, string $part): string
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            return match ($part) {
                'month' => "CAST(strftime('%m', {$column}) AS INTEGER)",
                'hour' => "CAST(strftime('%H', {$column}) AS INTEGER)",
                default => throw new \InvalidArgumentException("Unsupported date part: {$part}"),
            };
        }

        return match ($part) {
            'month' => "MONTH({$column})",
            'hour' => "HOUR({$column})",
            default => throw new \InvalidArgumentException("Unsupported date part: {$part}"),
        };
    }

    /**
     * @return array{total: float, paid: float, purchase_total: float, purchase_paid: float, month: float, year: float, previous_year: float, change: float, change_direction: string}
     */
    private function salesSummary(Carbon $now): array
    {
        $sales = DB::table('sales_orders')
            ->where('status', '!=', 'cancelled')
            ->selectRaw('COALESCE(SUM(total_amount), 0) AS total')
            ->selectRaw('COALESCE(SUM(paid_amount), 0) AS paid')
            ->first();

        $purchases = DB::table('purchase_orders')
            ->where('status', '!=', 'cancelled')
            ->selectRaw('COALESCE(SUM(total_amount), 0) AS total')
            ->selectRaw('COALESCE(SUM(paid_amount), 0) AS paid')
            ->first();

        $currentYearTotals = $this->groupedSalesTotals(
            $now->copy()->startOfYear(),
            $now->copy()->endOfYear(),
            'month',
        );
        $previousYearTotals = $this->groupedSalesTotals(
            $now->copy()->subYear()->startOfYear(),
            $now->copy()->startOfYear()->subSecond(),
            'month',
        );
        $currentMonth = (float) ($currentYearTotals[$now->month] ?? 0);
        $yearToDate = 0;
        $previousYearToDate = 0;

        for ($month = 1; $month <= $now->month; $month++) {
            $yearToDate += (float) ($currentYearTotals[$month] ?? 0);
            $previousYearToDate += (float) ($previousYearTotals[$month] ?? 0);
        }

        $change = $previousYearToDate > 0
            ? (($yearToDate - $previousYearToDate) / $previousYearToDate) * 100
            : ($yearToDate > 0 ? 100 : 0);

        return [
            'total' => (float) $sales->total,
            'paid' => (float) $sales->paid,
            'purchase_total' => (float) $purchases->total,
            'purchase_paid' => (float) $purchases->paid,
            'month' => $currentMonth,
            'year' => $yearToDate,
            'previous_year' => $previousYearToDate,
            'change' => abs($change),
            'change_direction' => $change >= 0 ? '↗' : '↘',
        ];
    }

    /**
     * @return array{completed: array{count: int, amount: float}, pending: array{count: int, amount: float}, failed: array{count: int, amount: float}}
     */
    private function paymentSummary(Carbon $since): array
    {
        $summary = [];

        foreach ([
            'completed' => 'paid',
            'pending' => ['unpaid', 'partial'],
            'failed' => 'failed',
        ] as $key => $statuses) {
            $query = DB::table('sales_orders')
                ->where('status', '!=', 'cancelled')
                ->where('updated_at', '>=', $since);

            if (is_array($statuses)) {
                $query->whereIn('payment_status', $statuses);
            } else {
                $query->where('payment_status', $statuses);
            }

            $payment = $query
                ->selectRaw('COUNT(*) AS orders')
                ->selectRaw('COALESCE(SUM(paid_amount), 0) AS paid')
                ->selectRaw(
                    'COALESCE(SUM(CASE WHEN total_amount > paid_amount THEN total_amount - paid_amount ELSE 0 END), 0) AS outstanding',
                )
                ->first();

            $summary[$key] = [
                'count' => (int) $payment->orders,
                'amount' => $key === 'pending' ? (float) $payment->outstanding : (float) $payment->paid,
            ];
        }

        return $summary;
    }

    private function percentage(float|int $value, float|int $total): int
    {
        if ($total <= 0) {
            return 0;
        }

        return min(100, (int) round(($value / $total) * 100));
    }

    private function formatQuantity(float $quantity, int $precision = 3): string
    {
        $formatted = number_format($quantity, $precision, '.', ',');

        if ($precision > 0) {
            $formatted = rtrim(rtrim($formatted, '0'), '.');
        }

        return $formatted;
    }
}
