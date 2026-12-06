<?php

namespace App\Tarandaly;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Model;
use Tarandaly\DataApi\Context;
use Tarandaly\DataApi\Field;
use Tarandaly\DataApi\Http\ProblemException;
use Tarandaly\DataApi\Resource;

final class InvoiceResource extends Resource
{
    protected static string $model = Invoice::class;

    protected static ?string $description = 'Invoices sent to customers. The server numbers them.';

    protected static ?string $title = 'number';

    public function fields(): array
    {
        return [
            // Read-only: the server gives the number (see App\Models\Invoice).
            Field::text('number')->readOnly()->searchable()->sortable()->filterable(),
            Field::belongsTo('customer_id', CustomerResource::class)->label('Customer')->required()->filterable(),
            Field::date('issued_on')->required()->sortable()->filterable(),
            Field::date('due_on')->sortable()->filterable(),
            Field::select('status', [
                ['value' => 'draft', 'label' => 'Draft', 'color' => 'gray'],
                ['value' => 'sent', 'label' => 'Sent', 'color' => 'blue'],
                ['value' => 'paid', 'label' => 'Paid', 'color' => 'green'],
                ['value' => 'void', 'label' => 'Void', 'color' => 'red'],
            ])->default('draft')->sortable()->filterable(),
            Field::decimal('total', 2)->min(0)->max(10000000)->default('0.00')->sortable()->filterable(),
            Field::dateTime('paid_at')->sortable()->filterable(),
            Field::longText('notes'),
            Field::dateTime('created_at')->readOnly()->role('created_at')->sortable(),
            Field::dateTime('updated_at')->readOnly()->role('updated_at')->sortable(),
        ];
    }

    public function creating(Model $record, array $values, Context $context): void
    {
        $this->prepare($record);
    }

    public function updating(Model $record, array $values, Context $context): void
    {
        $this->prepare($record);
    }

    /**
     * Only drafts can be deleted: an invoice that was sent is voided instead.
     */
    public function deleting(Model $record, Context $context): void
    {
        if ($record->getAttribute('status') !== 'draft') {
            throw ProblemException::conflict('Only draft invoices can be deleted. Void the invoice instead.');
        }
    }

    /**
     * Rules about several fields, checked on the values the invoice will have once saved (an update
     * may send the due date alone). The record's attributes are already set when this runs.
     */
    private function prepare(Model $invoice): void
    {
        $issued = $invoice->getAttribute('issued_on');
        $due = $invoice->getAttribute('due_on');
        if ($issued !== null && $due !== null && $due->lt($issued)) {
            throw ProblemException::validation(['due_on' => ['The due date cannot be before the issue date.']]);
        }

        // The server records when an invoice is paid, unless the client says when.
        if ($invoice->getAttribute('status') === 'paid' && $invoice->getAttribute('paid_at') === null) {
            $invoice->setAttribute('paid_at', now());
        }
    }
}
