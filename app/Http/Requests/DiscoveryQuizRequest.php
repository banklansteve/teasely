<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DiscoveryQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $quiz = config('discovery.quiz', []);

        if ($quiz === []) {
            return [
                'answers' => ['nullable', 'array'],
            ];
        }

        $rules = [
            'answers' => ['required', 'array', 'size:'.count($quiz)],
        ];

        foreach ($quiz as $item) {
            $id = $item['id'] ?? null;
            if (! $id) {
                continue;
            }
            $opts = collect($item['options'] ?? [])->keys()->all();
            $rules['answers.'.$id] = ['required', 'string', Rule::in($opts)];
        }

        return $rules;
    }
}
