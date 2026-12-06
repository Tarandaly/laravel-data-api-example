<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tarandaly\DataApi\Auth\TokenManager;
use Tests\TestCase;

/**
 * The shop as Tarandaly sees it: requests to the Tarandaly Data API with a token.
 */
class DataApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Headers of a request with a new token, acting as `$user` when given.
     *
     * @return array<string, string>
     */
    private function headers(?User $user = null): array
    {
        $token = app(TokenManager::class)->create('Test PC', ['*'], null, $user === null ? null : (string) $user->getKey());

        return ['Authorization' => 'Bearer '.$token['plain']];
    }

    public function test_requests_need_a_token(): void
    {
        $this->getJson('/tarandaly/v1/schema')
            ->assertUnauthorized()
            ->assertJsonPath('code', 'unauthenticated');
    }

    public function test_the_schema_lists_the_published_tables(): void
    {
        $tables = collect($this->getJson('/tarandaly/v1/schema', $this->headers())->assertOk()->json('tables'));

        $this->assertSame(['countries', 'customers', 'products', 'invoices'], $tables->pluck('name')->all());
        $this->assertSame('uuid', $tables->firstWhere('name', 'products')['key']['type']);
        $this->assertFalse($tables->firstWhere('name', 'countries')['abilities']['create']);
    }

    public function test_the_server_numbers_invoices(): void
    {
        $customer = Customer::factory()->create();
        $headers = $this->headers();

        $this->postJson('/tarandaly/v1/tables/invoices/records', ['data' => [
            'customer_id' => $customer->id,
            'issued_on' => '2026-12-06',
            'total' => '120.5',
        ]], $headers)
            ->assertCreated()
            ->assertJsonPath('data.number', 'INV-2026-0001')
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonPath('data.total', '120.50');

        $this->postJson('/tarandaly/v1/tables/invoices/records', ['data' => [
            'customer_id' => $customer->id,
            'issued_on' => '2026-12-06',
            'number' => 'MINE-1',
        ]], $headers)
            ->assertUnprocessable()
            ->assertJsonPath('errors.number.0', 'This field is read-only.');
    }

    public function test_the_due_date_cannot_be_before_the_issue_date(): void
    {
        $invoice = Invoice::factory()->create(['issued_on' => '2026-12-06', 'due_on' => '2026-12-20']);

        // Sent alone, the due date is checked against the saved issue date.
        $this->patchJson("/tarandaly/v1/tables/invoices/records/{$invoice->id}", ['data' => ['due_on' => '2026-12-01']], $this->headers())
            ->assertUnprocessable()
            ->assertJsonPath('errors.due_on.0', 'The due date cannot be before the issue date.');
    }

    public function test_paying_an_invoice_records_when(): void
    {
        $invoice = Invoice::factory()->sent()->create();

        $this->patchJson("/tarandaly/v1/tables/invoices/records/{$invoice->id}", ['data' => ['status' => 'paid']], $this->headers())
            ->assertOk()
            ->assertJsonPath('data.status', 'paid');

        $this->assertNotNull($invoice->fresh()->paid_at);
    }

    public function test_only_draft_invoices_can_be_deleted(): void
    {
        $sent = Invoice::factory()->sent()->create();
        $draft = Invoice::factory()->create();
        $headers = $this->headers();

        $this->deleteJson("/tarandaly/v1/tables/invoices/records/{$sent->id}", [], $headers)
            ->assertConflict()
            ->assertJsonPath('detail', 'Only draft invoices can be deleted. Void the invoice instead.');
        $this->deleteJson("/tarandaly/v1/tables/invoices/records/{$draft->id}", [], $headers)->assertNoContent();

        $this->assertModelExists($sent);
        $this->assertModelMissing($draft);
    }

    public function test_customers_with_invoices_are_kept(): void
    {
        $invoice = Invoice::factory()->create();

        $this->deleteJson("/tarandaly/v1/tables/customers/records/{$invoice->customer_id}", [], $this->headers())
            ->assertConflict()
            ->assertJsonPath('code', 'conflict');

        $this->assertModelExists($invoice->customer);
    }

    public function test_countries_are_read_only(): void
    {
        $this->postJson('/tarandaly/v1/tables/countries/records', ['data' => ['code' => 'XX', 'name' => 'Nowhere']], $this->headers())
            ->assertForbidden();

        $this->assertSame(0, Country::query()->count());
    }

    public function test_the_invoice_policy_applies_to_tokens_acting_as_a_user(): void
    {
        $clerk = User::factory()->create();
        $manager = User::factory()->create(['is_manager' => true]);
        $paid = Invoice::factory()->paid()->create();
        $draft = Invoice::factory()->create();

        $this->patchJson("/tarandaly/v1/tables/invoices/records/{$paid->id}", ['data' => ['notes' => 'Paid late']], $this->headers($clerk))
            ->assertForbidden();
        $this->deleteJson("/tarandaly/v1/tables/invoices/records/{$draft->id}", [], $this->headers($clerk))
            ->assertForbidden();

        $this->patchJson("/tarandaly/v1/tables/invoices/records/{$paid->id}", ['data' => ['notes' => 'Paid late']], $this->headers($manager))
            ->assertOk();
        $this->deleteJson("/tarandaly/v1/tables/invoices/records/{$draft->id}", [], $this->headers($manager))
            ->assertNoContent();
    }

    public function test_the_change_feed_sends_changes_made_on_the_web_side(): void
    {
        $headers = $this->headers();
        $cursor = $this->getJson('/tarandaly/v1/changes', $headers)->assertOk()->json('next_cursor');

        $this->post('/customers', ['name' => 'Web customer']);

        $changes = $this->getJson('/tarandaly/v1/changes?since='.$cursor, $headers)->assertOk()->json('changes');
        $this->assertCount(1, $changes);
        $this->assertSame(['customers', 'upsert', 'Web customer'], [$changes[0]['table'], $changes[0]['op'], $changes[0]['data']['name']]);
    }
}
