<?php

namespace Tests\Feature\Documents;

use App\Models\Client;
use App\Models\Document;
use App\Models\DocumentItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function test_bills_index_serializes_numeric_amounts_and_renders_edit_delete_controls(): void
    {
        $client = Client::factory()->create(['name' => 'Kool Imports']);
        Document::create([
            'client_id' => $client->id,
            'type' => 'bill',
            'status' => 'pending',
            'date' => '2026-11-17',
            'subtotal' => 1500000,
            'tax' => 0,
            'total' => 1500000,
            'paid' => 0,
            'doc_number' => 'CC-0001',
        ]);

        $jsonResponse = $this->actingAs($this->user)->getJson(route('bills.index'));
        $jsonResponse->assertOk();
        $row = $jsonResponse->json('data.0');
        $this->assertSame(0, $row['paid']);
        $this->assertSame(1500000, $row['total']);
        $this->assertSame(1500000, $row['balance']);

        $htmlResponse = $this->actingAs($this->user)->get(route('bills.index'));
        $htmlResponse->assertOk();
        $htmlResponse->assertSee('Number(b.paid) === 0', false);
        $htmlResponse->assertSee('openEdit(b.id)', false);
        $htmlResponse->assertSee('del(b.id)', false);
        $htmlResponse->assertSee('Medios de pago', false);
        $htmlResponse->assertSee('form.payment_methods', false);
        $htmlResponse->assertSee('67817145938', false);
        $htmlResponse->assertSee('3158396238', false);
    }

    public function test_pending_unpaid_bill_can_be_edited_and_deleted(): void
    {
        $client = Client::factory()->create(['name' => 'Kool Imports']);
        $bill = Document::create([
            'client_id' => $client->id,
            'type' => 'bill',
            'status' => 'pending',
            'date' => '2026-11-17',
            'subtotal' => 350,
            'tax' => 0,
            'total' => 350,
            'paid' => 0,
            'doc_number' => 'CC-0002',
            'notes' => 'Nota inicial',
        ]);

        DocumentItem::create([
            'document_id' => $bill->id,
            'service_name' => 'Servicio inicial',
            'description' => '',
            'quantity' => 1,
            'unit_price' => 350,
            'subtotal' => 0,
        ]);

        $editData = $this->actingAs($this->user)->getJson(route('bills.edit-data', $bill));
        $editData->assertOk();
        $this->assertSame(0, $editData->json('paid'));
        $this->assertSame(350, $editData->json('items.0.subtotal'));
        $this->assertSame(Document::DEFAULT_PAYMENT_METHODS, $editData->json('payment_methods'));

        $updateResponse = $this->actingAs($this->user)->putJson(route('bills.update', $bill), [
            'client_id' => $client->id,
            'date' => '2026-12-30',
            'due_date' => '2027-01-15',
            'notes' => 'Nota actualizada',
            'payment_methods' => Document::DEFAULT_PAYMENT_METHODS,
            'items' => [
                [
                    'service_name' => 'Servicio corregido',
                    'description' => 'Detalle actualizado',
                    'quantity' => 2,
                    'unit_price' => 750000,
                ],
            ],
        ]);

        $updateResponse->assertOk();
        $bill->refresh();
        $this->assertSame(1500000.0, (float) $bill->total);
        $this->assertSame('Nota actualizada', $bill->notes);
        $this->assertSame(Document::DEFAULT_PAYMENT_METHODS, $bill->payment_methods);
        $this->assertCount(1, $bill->items);
        $this->assertSame('Servicio corregido', $bill->items->first()->service_name);

        $deleteResponse = $this->actingAs($this->user)->deleteJson(route('bills.destroy', $bill));
        $deleteResponse->assertOk();
        $this->assertDatabaseMissing('documents', ['id' => $bill->id]);
    }

    public function test_new_bill_always_defaults_payment_methods_when_omitted(): void
    {
        $client = Client::factory()->create(['name' => 'Kool Imports']);

        $response = $this->actingAs($this->user)->postJson(route('bills.store'), [
            'client_id' => $client->id,
            'date' => '2026-12-30',
            'notes' => '',
            'items' => [
                [
                    'service_name' => 'Asesoría',
                    'quantity' => 1,
                    'unit_price' => 500000,
                ],
            ],
        ]);

        $response->assertOk();

        $bill = Document::where('type', 'bill')->latest('id')->firstOrFail();
        $this->assertSame(Document::DEFAULT_PAYMENT_METHODS, $bill->payment_methods);
    }
}
