<?php

namespace App\Http\Controllers\Admin;

use App\Models\PackageCategory;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PackageCategoryController extends ResourceController
{
    protected string $model = PackageCategory::class;
    protected string $title = 'Package categories';
    protected string $singular = 'Package category';
    protected string $route = 'package-categories';
    protected array $searchable = ['name', 'slug', 'title'];

    protected function fields(?Model $record): array
    {
        return [
            'name' => ['label' => 'Name (tabs & menus)', 'type' => 'text', 'rules' => ['required', 'max:80'], 'col' => 'col-md-6'],
            'slug' => ['label' => 'Slug', 'type' => 'text', 'rules' => ['required', 'alpha_dash', 'max:60', Rule::unique('package_categories', 'slug')->ignore($record?->id)], 'col' => 'col-md-6'],
            'eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'rules' => ['nullable', 'max:120'], 'col' => 'col-md-6'],
            'anchor' => ['label' => 'Pricing page anchor', 'type' => 'text', 'rules' => ['nullable', 'alpha_dash', 'max:60'], 'col' => 'col-md-6'],
            'title' => ['label' => 'Section title', 'type' => 'text', 'rules' => ['nullable', 'max:200']],
            'subtitle' => ['label' => 'Section subtitle', 'type' => 'textarea', 'rules' => ['nullable', 'max:600']],
            'service_slug' => ['label' => 'Shown on service page', 'type' => 'select', 'options' => Service::query()->pluck('title', 'slug')->all(), 'rules' => ['nullable', 'max:80'], 'col' => 'col-md-6'],
            'sort' => ['label' => 'Order', 'type' => 'number', 'rules' => ['nullable', 'integer'], 'col' => 'col-md-6'],
            'is_active' => ['label' => 'Available', 'type' => 'checkbox', 'col' => 'col-md-6'],
            'show_on_home' => ['label' => 'Show in homepage pricing tabs', 'type' => 'checkbox', 'col' => 'col-md-6'],
        ];
    }

    protected function columns(): array
    {
        return ['name' => 'Name', 'slug' => 'Slug', 'packages_count' => 'Packages', 'show_on_home' => 'Homepage', 'is_active' => 'Available'];
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()->withCount('packages');
    }
}
