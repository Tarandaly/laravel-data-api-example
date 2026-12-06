<?php

namespace App\Tarandaly;

use App\Models\Country;
use Tarandaly\DataApi\Field;
use Tarandaly\DataApi\Resource;

/**
 * A reference table: Tarandaly reads it (for the country of customers) but never changes it.
 */
final class CountryResource extends Resource
{
    protected static string $model = Country::class;

    protected static ?string $description = 'Countries of customers. Managed by the web application.';

    protected static ?string $title = 'name';

    protected static array $actions = ['read'];

    public function fields(): array
    {
        return [
            Field::text('code')->max(2)->sortable()->filterable(),
            Field::text('name')->max(80)->searchable()->sortable(),
        ];
    }
}
