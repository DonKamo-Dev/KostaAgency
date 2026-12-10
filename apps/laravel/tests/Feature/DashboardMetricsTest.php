<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Document;
use App\Models\Expense;
use App\Models\SiteVisit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardMetricsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_preserves_totals_by_status_and_date(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 10)->startOfDay());
        $client = Client::factory()->create(['name' => 'Kosta Client']);

        foreach ([
            ['invoice', 'pending', '2026-12-01', '2026-12-09', 170, 50],
            ['invoice', 'pending', '2026-12-10', '2026-12-10', 30, 0],
            ['invoice', 'paid', '2026-11-30', '2026-12-01', 100, 100],
            ['invoice', 'cancelled', '2026-12-02', '2026-12-03', 400, 20],
            ['quote', 'pending', '2026-12-03', null, 40, 0],
            ['quote', 'converted', '2026-12-03', null, 80, 0],
            ['bill', 'pending', '2026-12-03', null, 90, 25],
        ] as [$type, $status, $date, $dueDate, $total, $paid]) {
            Document::create([
                'client_id' => $client->id,
                'type' => $type,
                'status' => $status,
                'date' => $date,
                'due_date' => $dueDate,
                'total' => $total,
                'paid' => $paid,
            ]);
        }

        Expense::create(['category' => 'Software', 'date' => '2026-12-01', 'amount' => 20]);
        Expense::create(['category' => 'Software', 'date' => '2026-11-30', 'amount' => 10]);
        SiteVisit::create(['visitor_hash' => 'visitor', 'path' => '/', 'source_channel' => 'instagram', 'device_type' => 'mobile']);
        SiteVisit::create(['visitor_hash' => 'visitor', 'path' => '/contacto', 'source_channel' => 'direct']);

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard', ['range' => 'today']))
            ->assertOk()
            ->assertViewHas('totalInvoiced', 300)
            ->assertViewHas('totalCollected', 150)
            ->assertViewHas('overdueCount', 1)
            ->assertViewHas('overdueAmount', 120)
            ->assertViewHas('pendingQuotesValue', 40)
            ->assertViewHas('conversionRate', 50)
            ->assertViewHas('pendingBillsAmount', 65)
            ->assertViewHas('totalExpenses', 30)
            ->assertViewHas('thisMonthExpenses', 20)
            ->assertViewHas('thisMonthIncome', 200)
            ->assertViewHas('incomeGrowthPct', 100)
            ->assertViewHas('totalPageviews', 2)
            ->assertViewHas('uniqueVisitors', 1)
            ->assertViewHas('socialSharePct', 50)
            ->assertViewHas('mobileSharePct', 50);
    }
}
