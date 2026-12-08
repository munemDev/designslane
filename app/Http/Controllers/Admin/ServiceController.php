<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;
use App\Models\Lead;
use App\Models\PortfolioCategory;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ServiceController extends ResourceController
{
    protected string $model = Service::class;
    protected string $title = 'Services';
    protected string $singular = 'Service';
    protected string $route = 'services';
    protected array $searchable = ['title', 'slug', 'summary'];

    protected function fields(?Model $record): array
    {
        return [
            'title' => ['label' => 'Title', 'type' => 'text', 'rules' => ['required', 'max:120'], 'col' => 'col-md-6'],
            'slug' => ['label' => 'URL slug', 'type' => 'text', 'rules' => ['required', 'alpha_dash', 'max:80', Rule::unique('services', 'slug')->ignore($record?->id), Rule::notIn(['about', 'contact', 'pricing', 'portfolio', 'reviews', 'admin', 'blog', 'order', 'logo-maker', 'ai-agent', 'thank-you'])], 'col' => 'col-md-6', 'help' => 'Page address, e.g. /logo-design'],
            'nav_label' => ['label' => 'Menu label', 'type' => 'text', 'rules' => ['nullable', 'max:80'], 'col' => 'col-md-6'],
            'eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'rules' => ['nullable', 'max:120'], 'col' => 'col-md-6'],
            'headline' => ['label' => 'Hero headline', 'type' => 'text', 'rules' => ['required', 'max:200']],
            'intro' => ['label' => 'Hero paragraph', 'type' => 'textarea', 'rules' => ['nullable', 'max:1000']],
            'summary' => ['label' => 'Summary (cards, menus, meta)', 'type' => 'textarea', 'rules' => ['nullable', 'max:400']],
            'hero_image' => ['label' => 'Hero image', 'type' => 'image', 'rules' => ['nullable', 'max:255'], 'col' => 'col-md-6'],
            'side_image' => ['label' => 'Overview image', 'type' => 'image', 'rules' => ['nullable', 'max:255'], 'col' => 'col-md-6'],
            'about_title' => ['label' => 'Overview title', 'type' => 'text', 'rules' => ['nullable', 'max:200']],
            'about_body' => ['label' => 'Overview text', 'type' => 'textarea', 'rules' => ['nullable', 'max:2000']],
            'benefits' => ['label' => 'Benefits', 'type' => 'pairs', 'help' => 'One per line: Title | Text | (icon path) | (image path)'],
            'process' => ['label' => 'Process steps', 'type' => 'pairs', 'help' => 'One per line: Title | Text | (icon path)'],
            'deliverables' => ['label' => 'Deliverables', 'type' => 'lines', 'help' => 'One per line'],
            'portfolio_category' => ['label' => 'Portfolio category', 'type' => 'select', 'options' => PortfolioCategory::query()->pluck('name', 'slug')->all(), 'rules' => ['nullable', 'max:60'], 'col' => 'col-md-4'],
            'faq_group' => ['label' => 'FAQ group', 'type' => 'select', 'options' => Faq::GROUPS, 'rules' => ['nullable', 'max:60'], 'col' => 'col-md-4'],
            'project_type' => ['label' => 'Contact form project type', 'type' => 'select', 'options' => array_combine(Lead::PROJECT_TYPES, Lead::PROJECT_TYPES), 'rules' => ['nullable', Rule::in(Lead::PROJECT_TYPES)], 'col' => 'col-md-4'],
            'sort' => ['label' => 'Order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0'], 'col' => 'col-md-4'],
            'is_active' => ['label' => 'Published', 'type' => 'checkbox', 'col' => 'col-md-4'],
            'show_in_nav' => ['label' => 'Show in menus', 'type' => 'checkbox', 'col' => 'col-md-4'],
        ];
    }

    protected function columns(): array
    {
        return ['title' => 'Title', 'slug' => 'Slug', 'sort' => 'Order', 'is_active' => 'Published'];
    }
}
