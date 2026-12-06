<?php

namespace App\Tarandaly;

use App\Models\Product;
use Tarandaly\DataApi\Field;
use Tarandaly\DataApi\Resource;

final class ProductResource extends Resource
{
    protected static string $model = Product::class;

    protected static ?string $description = 'What the shop sells.';

    protected static ?string $title = 'name';

    public function fields(): array
    {
        return [
            Field::text('sku')->label('SKU')->required()->max(40)->unique()->searchable()->sortable()->filterable(),
            Field::text('name')->required()->max(120)->searchable()->sortable()->filterable(),
            Field::select('category', [
                'books' => 'Books',
                'stationery' => 'Stationery',
                'electronics' => 'Electronics',
                'gifts' => 'Gifts',
            ])->required()->sortable()->filterable(),
            Field::decimal('price', 2)->required()->min(0)->sortable()->filterable(),
            Field::integer('stock')->min(0)->default(0)->sortable()->filterable(),
            Field::boolean('active')->default(true)->filterable(),
            Field::longText('description'),
            Field::dateTime('created_at')->readOnly()->role('created_at')->sortable(),
            Field::dateTime('updated_at')->readOnly()->role('updated_at')->sortable(),
        ];
    }
}
