<?php

namespace App\Http\Requests;

use App\Models\Lead;
use App\Models\Package;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => strtolower(trim((string) $this->input('email'))),
            'phone' => trim((string) $this->input('phone')),
            'nda' => $this->boolean('nda'),
        ]);
    }

    public function rules(): array
    {
        // Package orders (the "Start now" popup) only need contact details; the package says the rest.
        $order = $this->input('type') === 'package';

        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9+()\-.\s]{6,40}$/'],
            'project_type' => [$order ? 'nullable' : 'required', Rule::in(Lead::PROJECT_TYPES)],
            'message' => $order ? ['nullable', 'string', 'max:5000'] : ['required', 'string', 'min:10', 'max:5000'],
            'budget' => [$order ? 'nullable' : 'required', Rule::in(Lead::BUDGETS)],
            'nda' => ['boolean'],
            'type' => ['nullable', Rule::in(array_keys(Lead::TYPES))],
            'package_slug' => [$order ? 'required' : 'nullable', 'string', 'max:80', function ($attribute, $value, $fail) {
                if (! Package::query()->available()->where('slug', $value)->exists()) {
                    $fail('That package is no longer available. Please choose another one.');
                }
            }],
            'source_url' => ['nullable', 'string', 'max:500'],
            'utm' => ['nullable', 'string', 'max:1500'],
            'website' => ['nullable', 'string', 'max:200'], // honeypot
            '_started' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'project_type.in' => 'Please choose a project type.',
            'budget.in' => 'Please choose a budget range.',
            'message.min' => 'Tell us a little more about your project (at least 10 characters).',
        ];
    }
}
