<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\InvoiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['number', 'customer_id', 'issued_on', 'due_on', 'status', 'total', 'paid_at', 'notes'])]
class Invoice extends Model
{
    /** @use HasFactory<InvoiceFactory> */
    use HasFactory;

    /**
     * The server numbers invoices, wherever they are created (web page, API, seeders...).
     */
    protected static function booted(): void
    {
        static::creating(function (Invoice $invoice): void {
            $invoice->number ??= static::nextNumber($invoice->issued_on);
        });
    }

    /**
     * The next number of the year, e.g. INV-2026-0042. Two invoices created at the same moment
     * may get the same number; the unique index then refuses the second one, which can be sent
     * again. A busy application would rather use a counter table.
     */
    public static function nextNumber(?CarbonInterface $on = null): string
    {
        $prefix = 'INV-'.($on ?? now())->year.'-';
        $last = static::query()->where('number', 'like', $prefix.'%')->orderByDesc('number')->value('number');
        $next = $last === null ? 1 : (int) substr((string) $last, strlen($prefix)) + 1;

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'issued_on' => 'date',
            'due_on' => 'date',
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
