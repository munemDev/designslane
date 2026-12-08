<?php

namespace App\Http\Controllers\Admin;

use App\Models\Stat;
use Illuminate\Database\Eloquent\Model;

class StatController extends ResourceController
{
    protected string $model = Stat::class;
    protected string $title = 'Stats';
    protected string $singular = 'Stat';
    protected string $route = 'stats';
    protected array $searchable = ['label'];

    protected function fields(?Model $record): array
    {
        return [
            'label' => ['label' => 'Label', 'type' => 'text', 'rules' => ['required', 'max:80'], 'col' => 'col-md-6'],
            'value' => ['label' => 'Number', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0'], 'col' => 'col-md-3'],
            'suffix' => ['label' => 'Suffix', 'type' => 'text', 'rules' => ['nullable', 'max:8'], 'col' => 'col-md-3', 'help' => 'e.g. + or %'],
            'sort' => ['label' => 'Order', 'type' => 'number', 'rules' => ['nullable', 'integer'], 'col' => 'col-md-6'],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'col' => 'col-md-6'],
        ];
    }

    protected function columns(): array
    {
        return ['label' => 'Label', 'display' => 'Shown as', 'is_active' => 'Visible'];
    }

    protected function cell(Model $record, string $key): mixed
    {
        return $key === 'display' ? number_format($record->value).$record->suffix : parent::cell($record, $key);
    }
}
