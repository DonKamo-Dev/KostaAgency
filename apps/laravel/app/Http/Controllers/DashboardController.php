<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Document;
use App\Models\Expense;
use App\Models\Lead;
use App\Models\Service;
use App\Models\SiteVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $since = now()->subMonths(5)->startOfMonth();
        $now = now();

        // ── 1. Real Web Traffic, Geolocation & Social Analytics ────
        $analyticsRange = $request->query('range', '30d');
        if (! in_array($analyticsRange, ['today', '7d', '30d', 'all'], true)) {
            $analyticsRange = '30d';
        }

        $uniqueVisitors = 0;
        $totalPageviews = 0;
        $todayVisitors = 0;
        $socialVisits = 0;
        $socialSharePct = 0;
        $mobileSharePct = 0;
        $topLocations = collect();
        $trafficSources = collect();
        $topPages = collect();

        if (SiteVisit::ensureTableExists()) {
            $visitsQuery = SiteVisit::query();

            if ($analyticsRange === 'today') {
                $visitsQuery->whereDate('created_at', $now->toDateString());
            } elseif ($analyticsRange === '7d') {
                $visitsQuery->where('created_at', '>=', $now->copy()->subDays(7));
            } elseif ($analyticsRange === '30d') {
                $visitsQuery->where('created_at', '>=', $now->copy()->subDays(30));
            }

            $trafficTotals = (clone $visitsQuery)
                ->selectRaw('COUNT(*) AS pageviews, COUNT(DISTINCT visitor_hash) AS visitors')
                ->selectRaw('COUNT(CASE WHEN source_channel IN (?, ?, ?, ?, ?, ?, ?) THEN 1 END) AS social_visits', [
                    'instagram', 'tiktok', 'facebook', 'whatsapp', 'linkedin', 'youtube', 'x',
                ])
                ->selectRaw('COUNT(CASE WHEN device_type IN (?, ?) THEN 1 END) AS mobile_visits', ['mobile', 'tablet'])
                ->toBase()->first();

            $totalPageviews = (int) $trafficTotals->pageviews;
            $uniqueVisitors = (int) $trafficTotals->visitors;

            $todayVisitors = SiteVisit::query()
                ->whereDate('created_at', $now->toDateString())
                ->distinct('visitor_hash')
                ->count('visitor_hash');

            $socialVisits = (int) $trafficTotals->social_visits;

            $socialSharePct = $totalPageviews > 0
                ? round(($socialVisits / $totalPageviews) * 100, 1)
                : 0;

            $mobileSharePct = $totalPageviews > 0
                ? round(($trafficTotals->mobile_visits / $totalPageviews) * 100, 1)
                : 0;

            // Top Locations (Country + City)
            $topLocations = (clone $visitsQuery)
                ->selectRaw('country_code, country_name, city_name, COUNT(*) as visits, COUNT(DISTINCT visitor_hash) as unique_visitors')
                ->groupBy('country_code', 'country_name', 'city_name')
                ->orderByDesc('visits')
                ->limit(6)
                ->get()
                ->map(function ($row) use ($totalPageviews) {
                    $flag = SiteVisit::flagEmoji($row->country_code);
                    $city = trim((string) $row->city_name);
                    $country = trim((string) ($row->country_name ?: 'Desconocido'));
                    $label = $city !== '' && $city !== 'Red Local'
                        ? "{$city}, {$country}"
                        : $country;

                    return (object) [
                        'flag'            => $flag,
                        'country_code'    => $row->country_code,
                        'country_name'    => $country,
                        'city_name'       => $city ?: 'General',
                        'label'           => $label,
                        'visits'          => (int) $row->visits,
                        'unique_visitors' => (int) $row->unique_visitors,
                        'pct'             => $totalPageviews > 0 ? round(($row->visits / $totalPageviews) * 100, 1) : 0,
                    ];
                });

            // Traffic Sources (Social Networks, Google, Direct, Referral)
            $trafficSources = (clone $visitsQuery)
                ->selectRaw('source_channel, COUNT(*) as visits, COUNT(DISTINCT visitor_hash) as unique_visitors')
                ->groupBy('source_channel')
                ->orderByDesc('visits')
                ->get()
                ->map(function ($row) use ($totalPageviews) {
                    $meta = SiteVisit::channelMeta((string) $row->source_channel);

                    return (object) [
                        'channel'         => $row->source_channel,
                        'label'           => $meta['label'],
                        'color'           => $meta['color'],
                        'is_social'       => $meta['is_social'],
                        'visits'          => (int) $row->visits,
                        'unique_visitors' => (int) $row->unique_visitors,
                        'pct'             => $totalPageviews > 0 ? round(($row->visits / $totalPageviews) * 100, 1) : 0,
                    ];
                });

            // Top Visited Public Pages
            $pageLabels = [
                '/'           => 'Inicio (Landing)',
                '/portafolio' => 'Portafolio & Casos',
                '/kamo'       => 'Perfil Kamo (Bento)',
                '/cv'         => 'CV / Perfil',
                '/perfil'     => 'Perfil',
                '/contacto'   => 'Contacto / Cotizar',
                '/privacidad' => 'Privacidad',
            ];

            $topPages = (clone $visitsQuery)
                ->selectRaw('path, COUNT(*) as visits, COUNT(DISTINCT visitor_hash) as unique_visitors')
                ->groupBy('path')
                ->orderByDesc('visits')
                ->limit(5)
                ->get()
                ->map(function ($row) use ($pageLabels, $totalPageviews) {
                    return (object) [
                        'path'            => $row->path,
                        'label'           => $pageLabels[$row->path] ?? $row->path,
                        'visits'          => (int) $row->visits,
                        'unique_visitors' => (int) $row->unique_visitors,
                        'pct'             => $totalPageviews > 0 ? round(($row->visits / $totalPageviews) * 100, 1) : 0,
                    ];
                });
        }

        // Aggregate document and expense metrics in one query per table.
        $monthStart = $now->copy()->startOfMonth()->toDateString();
        $previousMonthStart = $now->copy()->startOfMonth()->subMonth()->toDateString();
        $nextMonthStart = $now->copy()->startOfMonth()->addMonth()->toDateString();

        $documentTotals = Document::query()
            ->selectRaw("
                COALESCE(SUM(CASE WHEN type = 'invoice' AND status != 'cancelled' THEN total END), 0) AS invoiced,
                COALESCE(SUM(CASE WHEN type = 'invoice' AND status != 'cancelled' THEN paid END), 0) AS collected,
                COUNT(CASE WHEN type = 'quote' AND status != 'cancelled' THEN 1 END) AS quotes,
                COUNT(CASE WHEN type = 'quote' AND status = 'pending' THEN 1 END) AS pending_quotes,
                COALESCE(SUM(CASE WHEN type = 'quote' AND status = 'pending' THEN total END), 0) AS pending_quote_value,
                COUNT(CASE WHEN type = 'quote' AND status = 'converted' THEN 1 END) AS converted_quotes,
                COUNT(CASE WHEN type = 'invoice' AND status != 'cancelled' THEN 1 END) AS invoices,
                COUNT(CASE WHEN type = 'invoice' AND status = 'paid' THEN 1 END) AS paid_invoices,
                COUNT(CASE WHEN type = 'invoice' AND status NOT IN ('paid', 'cancelled') AND due_date < ? THEN 1 END) AS overdue_count,
                COALESCE(SUM(CASE WHEN type = 'invoice' AND status NOT IN ('paid', 'cancelled') AND due_date < ? THEN total - paid END), 0) AS overdue_amount,
                COUNT(CASE WHEN type = 'bill' AND status != 'cancelled' THEN 1 END) AS bills,
                COUNT(CASE WHEN type = 'bill' AND status NOT IN ('paid', 'cancelled') THEN 1 END) AS pending_bills,
                COALESCE(SUM(CASE WHEN type = 'bill' AND status NOT IN ('paid', 'cancelled') THEN total - paid END), 0) AS pending_bill_amount,
                COALESCE(SUM(CASE WHEN type = 'invoice' AND status != 'cancelled' AND date >= ? AND date < ? THEN total END), 0) AS this_month_income,
                COALESCE(SUM(CASE WHEN type = 'invoice' AND status != 'cancelled' AND date >= ? AND date < ? THEN total END), 0) AS last_month_income
            ", [
                $now->toDateString(), $now->toDateString(),
                $monthStart, $nextMonthStart, $previousMonthStart, $monthStart,
            ])
            ->toBase()->first();

        $expenseTotals = Expense::query()
            ->selectRaw('COUNT(*) AS expenses, COALESCE(SUM(amount), 0) AS total')
            ->selectRaw('COALESCE(SUM(CASE WHEN date >= ? AND date < ? THEN amount END), 0) AS this_month_total', [$monthStart, $nextMonthStart])
            ->toBase()->first();

        $totalInvoiced = $documentTotals->invoiced;
        $totalCollected = $documentTotals->collected;
        $totalExpenses = $expenseTotals->total;
        $netProfit = $totalCollected - $totalExpenses;
        $outstandingAmount = max(0, $totalInvoiced - $totalCollected);

        $quotesTotalCount = $totalQuotes = (int) $documentTotals->quotes;
        $pendingQuotes = (int) $documentTotals->pending_quotes;
        $pendingQuotesValue = $documentTotals->pending_quote_value;
        $invoicesTotalCount = (int) $documentTotals->invoices;
        $paidInvoicesCount = (int) $documentTotals->paid_invoices;
        $overdueCount = (int) $documentTotals->overdue_count;
        $overdueAmount = $documentTotals->overdue_amount;
        $billsTotalCount = (int) $documentTotals->bills;
        $pendingBillsCount = (int) $documentTotals->pending_bills;
        $pendingBillsAmount = $documentTotals->pending_bill_amount;
        $expensesTotalCount = (int) $expenseTotals->expenses;

        $convertedQuotes = (int) $documentTotals->converted_quotes;
        $conversionRate = $totalQuotes > 0
            ? round(($convertedQuotes / $totalQuotes) * 100, 1)
            : 0;

        $thisMonthIncome = $documentTotals->this_month_income;
        $lastMonthIncome = $documentTotals->last_month_income;
        $incomeGrowthPct = $lastMonthIncome > 0
            ? round((($thisMonthIncome - $lastMonthIncome) / $lastMonthIncome) * 100, 1)
            : null;
        $thisMonthExpenses = $expenseTotals->this_month_total;

        // ── 6. Top clients ─────────────────────────────────────────
        $topClients = Document::query()
            ->where('type', 'invoice')->where('status', '!=', 'cancelled')
            ->join('clients', 'clients.id', '=', 'documents.client_id')
            ->selectRaw('clients.name, SUM(documents.total) as revenue, COUNT(*) as invoice_count')
            ->groupBy('clients.id', 'clients.name')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get();

        // ── 7. Chart data (6 months) ───────────────────────────────
        $isSqlite = DB::connection()->getDriverName() === 'sqlite';
        $yearMonthSelect = $isSqlite
            ? "strftime('%Y', date) as year, CAST(strftime('%m', date) AS INTEGER) as month"
            : 'YEAR(date) as year, MONTH(date) as month';

        $incomeByMonth = Document::query()
            ->where('type', 'invoice')->where('status', '!=', 'cancelled')
            ->where('date', '>=', $since)
            ->selectRaw("{$yearMonthSelect}, SUM(total) as total")
            ->groupBy('year', 'month')->get()
            ->keyBy(fn ($r) => "{$r->year}-{$r->month}");

        $expensesByMonth = Expense::query()
            ->where('date', '>=', $since)
            ->selectRaw("{$yearMonthSelect}, SUM(amount) as total")
            ->groupBy('year', 'month')->get()
            ->keyBy(fn ($r) => "{$r->year}-{$r->month}");

        $months = $incomeData = $expenseData = $profitData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->locale('es')->isoFormat('MMM');
            $key = "{$date->year}-{$date->month}";
            $inc = (float) ($incomeByMonth[$key]->total ?? 0);
            $exp = (float) ($expensesByMonth[$key]->total ?? 0);
            $incomeData[] = $inc;
            $expenseData[] = $exp;
            $profitData[] = round($inc - $exp, 2);
        }

        // ── 8. Recent activity & general counts ────────────────────
        $totalClients = Client::count();
        $totalServices = Service::count();
        $totalLeadsCount = Lead::count();

        $recentDocuments = Document::with('client')
            ->orderBy('created_at', 'desc')
            ->limit(8)->get();

        $monthGoal = 5000000;

        return view('dashboard.index', compact(
            'analyticsRange', 'uniqueVisitors', 'totalPageviews', 'todayVisitors',
            'socialVisits', 'socialSharePct', 'mobileSharePct',
            'topLocations', 'trafficSources', 'topPages',
            'totalInvoiced', 'totalCollected', 'totalExpenses', 'netProfit',
            'outstandingAmount',
            'quotesTotalCount', 'pendingQuotes', 'pendingQuotesValue',
            'invoicesTotalCount', 'paidInvoicesCount', 'overdueCount', 'overdueAmount',
            'billsTotalCount', 'pendingBillsCount', 'pendingBillsAmount',
            'expensesTotalCount',
            'conversionRate', 'convertedQuotes', 'totalQuotes',
            'thisMonthIncome', 'lastMonthIncome', 'incomeGrowthPct',
            'thisMonthExpenses', 'topClients', 'monthGoal',
            'totalClients', 'totalServices', 'totalLeadsCount', 'recentDocuments',
            'months', 'incomeData', 'expenseData', 'profitData'
        ));
    }
}
