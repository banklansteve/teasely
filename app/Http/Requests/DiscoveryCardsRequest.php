<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DiscoveryCardsRequest extends FormRequest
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
        $allowed = collect(config('discovery.personality_cards', []))->pluck('id')->all();

        return [
            'card_ids' => ['required', 'array', 'min:1', 'max:2'],
            'card_ids.*' => ['string', Rule::in($allowed)],
        ];
    }
}
