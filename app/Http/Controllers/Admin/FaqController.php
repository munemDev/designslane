<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class FaqController extends ResourceController
{
    protected string $model = Faq::class;
    protected string $title = 'FAQs';
    protected string $singular = 'FAQ';
    protected string $route = 'faqs';
    protected array $searchable = ['question', 'answer'];

    protected function fields(?Model $record): array
    {
        return [
            'question' => ['label' => 'Question', 'type' => 'text', 'rules' => ['required', 'max:255']],
            'answer' => ['label' => 'Answer', 'type' => 'textarea', 'rows' => 6, 'rules' => ['required', 'max:4000']],
            'group' => ['label' => 'Shown on', 'type' => 'select', 'options' => Faq::GROUPS, 'rules' => ['required', Rule::in(array_keys(Faq::GROUPS))], 'col' => 'col-md-4'],
            'sort' => ['label' => 'Order', 'type' => 'number', 'rules' => ['nullable', 'integer'], 'col' => 'col-md-4'],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'col' => 'col-md-4'],
        ];
    }

    protected function columns(): array
    {
        return ['question' => 'Question', 'group' => 'Page', 'sort' => 'Order', 'is_active' => 'Visible'];
    }

    protected function filters(): array
    {
        return ['group' => ['Page', Faq::GROUPS]];
    }

    protected function cell(Model $record, string $key): mixed
    {
        return $key === 'group' ? (Faq::GROUPS[$record->group] ?? $record->group) : parent::cell($record, $key);
    }
}
