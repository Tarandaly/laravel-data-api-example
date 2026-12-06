<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        $country = fn (string $code): ?int => Country::query()->where('code', $code)->value('id');

        $customers = [
            ['Mona Adel', 'mona@example.com', '+20 100 123 4567', 'EG', 'active', ['vip'], '5000.00', 'Prefers **WhatsApp** messages.'],
            ['Omar Hany', 'omar@example.com', '+962 79 555 0101', 'JO', 'active', ['wholesale', 'vip'], '20000.00', null],
            ['Salma Nabil', 'salma@example.com', null, 'EG', 'active', ['new'], '1000.00', null],
            ['شركة النيل للتجارة', 'sales@nile-trading.example', '+20 2 2345 6789', 'EG', 'active', ['wholesale'], '50000.00', 'Pays at the end of each month.'],
            ['Khalid Al-Mansour', 'khalid@example.com', '+966 55 123 4567', 'SA', 'active', [], '3000.00', null],
            ['Layla Hassan', 'layla@example.com', '+971 50 765 4321', 'AE', 'blocked', [], '0.00', 'Blocked until the November invoice is paid.'],
            ['مكتبة الأمل', 'info@alamal.example', '+212 522 123456', 'MA', 'active', ['wholesale', 'new'], '15000.00', null],
            ['Youssef Kamal', 'youssef@example.com', '+20 122 987 6543', 'EG', 'active', [], '2500.00', null],
            ['Nour Saleh', 'nour@example.com', '+965 6000 1234', 'KW', 'active', ['vip'], '8000.00', null],
            ['Tarek Fouad', null, '+20 111 222 3333', 'EG', 'active', ['new'], '500.00', null],
        ];
        foreach ($customers as [$name, $email, $phone, $code, $status, $tags, $limit, $notes]) {
            Customer::query()->create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'country_id' => $country($code),
                'status' => $status,
                'tags' => $tags,
                'credit_limit' => $limit,
                'notes' => $notes,
            ]);
        }

        $products = [
            ['BK-001', 'The Art of Arabic Calligraphy', 'books', '450.00', 12],
            ['BK-002', 'Cairo: A City Guide', 'books', '320.00', 25],
            ['ST-101', 'Notebook A5, dotted', 'stationery', '65.00', 240],
            ['ST-102', 'Fountain pen, black', 'stationery', '210.00', 40],
            ['ST-103', 'Desk organizer, bamboo', 'stationery', '380.00', 15],
            ['EL-201', 'USB-C charger 65 W', 'electronics', '890.00', 30],
            ['EL-202', 'Wireless mouse', 'electronics', '540.00', 0],
            ['GF-301', 'Gift card 500 EGP', 'gifts', '500.00', 100],
        ];
        foreach ($products as [$sku, $name, $category, $price, $stock]) {
            Product::query()->create(['sku' => $sku, 'name' => $name, 'category' => $category, 'price' => $price, 'stock' => $stock]);
        }

        // Model events are off while seeding, so the numbers are given here.
        $invoices = [
            ['mona@example.com', '2026-11-02', 'paid', '1350.00', '2026-11-10 09:30:00'],
            ['omar@example.com', '2026-11-05', 'paid', '8420.00', '2026-11-20 14:05:00'],
            ['sales@nile-trading.example', '2026-11-12', 'sent', '15600.00', null],
            ['layla@example.com', '2026-11-15', 'sent', '2100.00', null],
            ['khalid@example.com', '2026-11-18', 'void', '740.00', null],
            ['info@alamal.example', '2026-11-25', 'paid', '4860.00', '2026-12-01 11:00:00'],
            ['nour@example.com', '2026-12-01', 'sent', '3150.00', null],
            ['mona@example.com', '2026-12-03', 'draft', '920.00', null],
            ['youssef@example.com', '2026-12-04', 'draft', '275.00', null],
            ['omar@example.com', '2026-12-05', 'sent', '11280.00', null],
        ];
        foreach ($invoices as $i => [$email, $issued, $status, $total, $paidAt]) {
            Invoice::query()->create([
                'number' => sprintf('INV-2026-%04d', $i + 1),
                'customer_id' => Customer::query()->where('email', $email)->value('id'),
                'issued_on' => $issued,
                'due_on' => date('Y-m-d', (int) strtotime($issued.' +30 days')),
                'status' => $status,
                'total' => $total,
                'paid_at' => $paidAt,
            ]);
        }
    }
}
