<?php

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tarandaly\DataApi\Changes\Change;
use Tests\TestCase;

class ShopPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_page_shows_the_shop_and_how_to_connect(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('Connect Tarandaly')
            ->assertSee('Connect a database')
            ->assertSee('Import a table…')
            ->assertSee(url('/tarandaly'))
            ->assertSee('Mona Adel')
            ->assertSee('شركة النيل للتجارة')
            ->assertSee('INV-2026-0010');
    }

    public function test_a_customer_added_on_the_page_goes_to_the_change_feed(): void
    {
        $this->post('/customers', ['name' => 'مؤسسة الواحة', 'email' => 'oasis@example.com'])
            ->assertRedirect('/')
            ->assertSessionHas('status');

        $customer = Customer::query()->sole();
        $this->assertSame('مؤسسة الواحة', $customer->name);
        $this->assertSame(
            [['customers', (string) $customer->id, 'upsert']],
            Change::query()->get()->map(fn (Change $change) => [$change->table_name, $change->record_key, $change->op])->all(),
        );
    }

    public function test_the_form_is_validated(): void
    {
        $this->from('/')
            ->post('/customers', ['name' => '', 'email' => 'not an email'])
            ->assertRedirect('/')
            ->assertSessionHasErrors(['name', 'email']);

        $this->assertSame(0, Customer::query()->count());
    }

    public function test_the_page_is_hidden_outside_the_local_environment(): void
    {
        $this->app['env'] = 'production';

        $this->get('/')->assertNotFound();
    }
}
