<?php

namespace App\Http\Controllers\Admin;

use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;

class PortfolioItemController extends ResourceController
{
    protected string $model = PortfolioItem::class;
    protected string $title = 'Portfolio items';
    protected string $singular = 'Portfolio item';
    protected string $route = 'portfolio';
    protected array $searchable = ['title', 'client', 'alt'];
    protected array $with = ['category'];

    protected function fields(?Model $record): array
    {
        return [
            'title' => ['label' => 'Title', 'type' => 'text', 'rules' => ['required', 'max:150'], 'col' => 'col-md-6'],
            'client' => ['label' => 'Client', 'type' => 'text', 'rules' => ['nullable', 'max:150'], 'col' => 'col-md-6'],
            'portfolio_category_id' => ['label' => 'Category', 'type' => 'select', 'options' => PortfolioCategory::query()->orderBy('sort')->pluck('name', 'id')->all(), 'rules' => ['required', 'exists:portfolio_categories,id'], 'col' => 'col-md-6'],
            'alt' => ['label' => 'Alt text', 'type' => 'text', 'rules' => ['nullable', 'max:200'], 'col' => 'col-md-6', 'help' => 'Describe the image for screen readers & SEO'],
            'image' => ['label' => 'Full image', 'type' => 'image', 'rules' => ['required_without:image_upload', 'nullable', 'max:255'], 'col' => 'col-md-6'],
            'thumb' => ['label' => 'Thumbnail', 'type' => 'image', 'rules' => ['nullable', 'max:255'], 'col' => 'col-md-6', 'help' => 'Optional; the full image is used if empty'],
            'sort' => ['label' => 'Order', 'type' => 'number', 'rules' => ['nullable', 'integer'], 'col' => 'col-md-3'],
            'is_featured' => ['label' => 'Featured on homepage', 'type' => 'checkbox', 'col' => 'col-md-3'],
            'is_animated' => ['label' => 'Animated (GIF)', 'type' => 'checkbox', 'col' => 'col-md-3'],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'col' => 'col-md-3'],
        ];
    }

    protected function columns(): array
    {
        return ['preview' => '', 'title' => 'Title', 'category.name' => 'Category', 'is_featured' => 'Featured', 'is_active' => 'Visible'];
    }

    protected function filters(): array
    {
        return ['portfolio_category_id' => ['Category', PortfolioCategory::query()->orderBy('sort')->pluck('name', 'id')->all()], 'is_featured' => ['Featured', ['1' => 'Yes', '0' => 'No']]];
    }

    protected function cell(Model $record, string $key): mixed
    {
        if ($key === 'preview') {
            return new HtmlString('<img src="'.e($record->thumbUrl()).'" alt="" width="56" height="56" class="rounded object-fit-cover" loading="lazy">');
        }

        return parent::cell($record, $key);
    }

    protected function afterSave(Model $record, Request $request): void
    {
        if (! $record->thumb && $request->hasFile('image_upload')) {
            $record->forceFill(['thumb' => $record->image])->save();
        }
    }
}
