<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

/**
 * Applies to API requests made with a token that acts as a user:
 * php artisan tarandaly:token "Clerk PC" --ability="*" --user=<id>
 */
class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Paid invoices are closed: only managers change them.
     */
    public function update(User $user, Invoice $invoice): bool
    {
        return $invoice->getOriginal('status') !== 'paid' || $user->is_manager;
    }

    /**
     * Only managers delete invoices (and only drafts, see App\Tarandaly\InvoiceResource).
     */
    public function delete(User $user, Invoice $invoice): bool
    {
        return $user->is_manager;
    }
}
