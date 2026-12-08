<?php

namespace App\Http\Controllers\Admin;

use App\Models\ReviewPlatform;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ReviewPlatformController extends ResourceController
{
    protected string $model = ReviewPlatform::class;
    protected string $title = 'Review platforms';
    protected string $singular = 'Platform';
    protected string $route = 'review-platforms';
    protected array $searchable = ['name', 'slug'];

    protected function fields(?Model $record): array
    {
        return [
            'name' => ['label' => 'Name', 'type' => 'text', 'rules' => ['required', 'max:80'], 'col' => 'col-md-6'],
            'slug' => ['label' => 'Slug', 'type' => 'text', 'rules' => ['required', 'alpha_dash', 'max:60', Rule::unique('review_platforms', 'slug')->ignore($record?->id)], 'col' => 'col-md-6'],
            'url' => ['label' => 'Profile URL', 'type' => 'url', 'rules' => ['nullable', 'url', 'max:255']],
            'rating_label' => ['label' => 'Rating label', 'type' => 'text', 'rules' => ['nullable', 'max:60'], 'col' => 'col-md-6', 'help' => 'Must match your real public rating, e.g. "4.9 / 5"'],
            'sort' => ['label' => 'Order', 'type' => 'number', 'rules' => ['nullable', 'integer'], 'col' => 'col-md-3'],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'col' => 'col-md-3'],
        ];
    }

    protected function columns(): array
    {
        return ['name' => 'Name', 'rating_label' => 'Rating', 'url' => 'URL', 'is_active' => 'Visible'];
    }
}
