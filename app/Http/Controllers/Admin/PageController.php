<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PageController extends ResourceController
{
    protected string $model = Page::class;
    protected string $title = 'Legal & content pages';
    protected string $singular = 'Page';
    protected string $route = 'pages';
    protected array $searchable = ['title', 'slug'];
    protected string $orderBy = 'title';

    protected function fields(?Model $record): array
    {
        return [
            'title' => ['label' => 'Title', 'type' => 'text', 'rules' => ['required', 'max:150'], 'col' => 'col-md-6'],
            'slug' => ['label' => 'Slug', 'type' => 'text', 'rules' => ['required', 'alpha_dash', 'max:80', Rule::unique('pages', 'slug')->ignore($record?->id)], 'col' => 'col-md-6', 'help' => 'Public routes exist for: privacy-policy, terms-and-conditions, refund-policy, revision-policy'],
            'subtitle' => ['label' => 'Subtitle', 'type' => 'text', 'rules' => ['nullable', 'max:255']],
            'body' => ['label' => 'Content (HTML)', 'type' => 'html', 'rows' => 22, 'rules' => ['nullable', 'string', 'max:200000'], 'help' => 'Allowed: h2, h3, h4, p, ul, ol, li, strong, em, a, br, blockquote. Everything else is removed.'],
            'is_active' => ['label' => 'Published', 'type' => 'checkbox'],
        ];
    }

    protected function columns(): array
    {
        return ['title' => 'Title', 'slug' => 'Slug', 'updated_at' => 'Updated', 'is_active' => 'Published'];
    }
}
