<?php

namespace App\Http\Controllers\Admin;

use App\Models\PortfolioCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PortfolioCategoryController extends ResourceController
{
    protected string $model = PortfolioCategory::class;
    protected string $title = 'Portfolio categories';
    protected string $singular = 'Category';
    protected string $route = 'portfolio-categories';
    protected array $searchable = ['name', 'slug'];

    protected function fields(?Model $record): array
    {
        return [
            'name' => ['label' => 'Name', 'type' => 'text', 'rules' => ['required', 'max:80'], 'col' => 'col-md-6'],
            'slug' => ['label' => 'Slug', 'type' => 'text', 'rules' => ['required', 'alpha_dash', 'max:60', Rule::unique('portfolio_categories', 'slug')->ignore($record?->id)], 'col' => 'col-md-6'],
            'sort' => ['label' => 'Order', 'type' => 'number', 'rules' => ['nullable', 'integer'], 'col' => 'col-md-6'],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'col' => 'col-md-6'],
        ];
    }

    protected function columns(): array
    {
        return ['name' => 'Name', 'slug' => 'Slug', 'items_count' => 'Items', 'is_active' => 'Visible'];
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()->withCount('items');
    }
}
