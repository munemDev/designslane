<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class TestimonialController extends ResourceController
{
    protected string $model = Testimonial::class;
    protected string $title = 'Testimonials';
    protected string $singular = 'Testimonial';
    protected string $route = 'testimonials';
    protected array $searchable = ['author', 'body', 'location'];

    protected function fields(?Model $record): array
    {
        return [
            'author' => ['label' => 'Author', 'type' => 'text', 'rules' => ['required', 'max:120'], 'col' => 'col-md-6'],
            'platform' => ['label' => 'Source platform', 'type' => 'select', 'options' => Testimonial::PLATFORMS, 'rules' => ['nullable', Rule::in(array_keys(Testimonial::PLATFORMS))], 'col' => 'col-md-6'],
            'location' => ['label' => 'Location', 'type' => 'text', 'rules' => ['nullable', 'max:120'], 'col' => 'col-md-4'],
            'review_date' => ['label' => 'Date shown', 'type' => 'text', 'rules' => ['nullable', 'max:60'], 'col' => 'col-md-4', 'help' => 'As published on the platform'],
            'rating' => ['label' => 'Rating (1–5)', 'type' => 'number', 'rules' => ['nullable', 'integer', 'between:1,5'], 'col' => 'col-md-4'],
            'body' => ['label' => 'Review text', 'type' => 'textarea', 'rules' => ['nullable', 'max:3000'], 'help' => 'Only publish genuine reviews you have permission to show.'],
            'avatar' => ['label' => 'Avatar image', 'type' => 'image', 'rules' => ['nullable', 'max:255'], 'col' => 'col-md-4'],
            'video' => ['label' => 'Video path (mp4)', 'type' => 'text', 'rules' => ['nullable', 'max:255'], 'col' => 'col-md-4'],
            'poster' => ['label' => 'Video poster', 'type' => 'image', 'rules' => ['nullable', 'max:255'], 'col' => 'col-md-4'],
            'sort' => ['label' => 'Order', 'type' => 'number', 'rules' => ['nullable', 'integer'], 'col' => 'col-md-4'],
            'is_featured' => ['label' => 'Featured on homepage', 'type' => 'checkbox', 'col' => 'col-md-4'],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'col' => 'col-md-4'],
        ];
    }

    protected function columns(): array
    {
        return ['author' => 'Author', 'platform' => 'Platform', 'rating' => 'Rating', 'body' => 'Review', 'is_featured' => 'Featured', 'is_active' => 'Visible'];
    }

    protected function filters(): array
    {
        return ['platform' => ['Platform', Testimonial::PLATFORMS], 'is_featured' => ['Featured', ['1' => 'Yes', '0' => 'No']]];
    }
}
