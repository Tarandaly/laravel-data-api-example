<?php

namespace Tests\Unit;

use App\Models\Invoice;
use App\Models\User;
use App\Policies\InvoicePolicy;
use PHPUnit\Framework\TestCase;

class InvoicePolicyTest extends TestCase
{
    public function test_only_managers_change_paid_invoices(): void
    {
        $policy = new InvoicePolicy;

        $this->assertFalse($policy->update($this->user(manager: false), $this->invoice('paid')));
        $this->assertTrue($policy->update($this->user(manager: false), $this->invoice('sent')));
        $this->assertTrue($policy->update($this->user(manager: true), $this->invoice('paid')));
    }

    public function test_only_managers_delete_invoices(): void
    {
        $policy = new InvoicePolicy;

        $this->assertFalse($policy->delete($this->user(manager: false), $this->invoice('draft')));
        $this->assertTrue($policy->delete($this->user(manager: true), $this->invoice('draft')));
    }

    private function user(bool $manager): User
    {
        return new User(['name' => 'Someone', 'is_manager' => $manager]);
    }

    private function invoice(string $status): Invoice
    {
        return (new Invoice)->setRawAttributes(['status' => $status], sync: true);
    }
}
