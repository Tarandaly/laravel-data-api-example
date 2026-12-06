<?php

namespace App\Tarandaly;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Model;
use Tarandaly\DataApi\Context;
use Tarandaly\DataApi\Field;
use Tarandaly\DataApi\Http\ProblemException;
use Tarandaly\DataApi\Resource;

final class CustomerResource extends Resource
{
    protected static string $model = Customer::class;

    protected static ?string $description = 'People and companies who buy from the shop.';

    protected static ?string $title = 'name';

    public function fields(): array
    {
        return [
            Field::text('name')->required()->max(120)->searchable()->sortable()->filterable(),
            Field::email('email')->unique()->searchable()->sortable()->filterable(),
            Field::phone('phone')->max(40)->searchable(),
            Field::belongsTo('country_id', CountryResource::class)->label('Country')->filterable(),
            Field::select('status', [
                ['value' => 'active', 'label' => 'Active', 'color' => 'green'],
                ['value' => 'blocked', 'label' => 'Blocked', 'color' => 'red'],
            ])->default('active')->sortable()->filterable(),
            Field::multiSelect('tags', [
                ['value' => 'vip', 'label' => 'VIP', 'color' => 'amber'],
                ['value' => 'wholesale', 'label' => 'Wholesale', 'color' => 'blue'],
                ['value' => 'new', 'label' => 'New', 'color' => 'teal'],
            ])->filterable(),
            Field::decimal('credit_limit', 2)->min(0)->max(1000000)->default('0.00')->sortable()->filterable(),
            Field::longText('notes')->format('markdown'),
            Field::dateTime('created_at')->readOnly()->role('created_at')->sortable()->filterable(),
            Field::dateTime('updated_at')->readOnly()->role('updated_at')->sortable(),
        ];
    }

    /**
     * Invoices keep their customer: block a customer instead of deleting it.
     */
    public function deleting(Model $record, Context $context): void
    {
        if ($record instanceof Customer && $record->invoices()->exists()) {
            throw ProblemException::conflict('A customer with invoices cannot be deleted. Block the customer instead.');
        }
    }
}
