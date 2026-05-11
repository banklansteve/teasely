<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreUserMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'file' => ['nullable', 'file', 'image', 'max:8192'],
            'media_type' => ['nullable', 'in:image,video'],
            'provider' => ['nullable', 'string', 'max:40'],
            'provider_public_id' => ['nullable', 'string', 'max:255'],
            'secure_url' => ['nullable', 'url', 'max:2048'],
            'thumbnail_url' => ['nullable', 'url', 'max:2048'],
            'bytes' => ['nullable', 'integer', 'min:1'],
            'duration_seconds' => ['nullable', 'integer', 'min:0'],
            'is_primary' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            if ($this->hasFile('file')) {
                return;
            }

            if (! $this->filled('secure_url')) {
                $v->errors()->add('secure_url', __('Provide a media URL or choose an image file to upload.'));

                return;
            }

            if (! $this->filled('provider_public_id')) {
                $v->errors()->add('provider_public_id', __('A stable media id is required when using a URL.'));
            }

            if (! $this->filled('media_type')) {
                $v->errors()->add('media_type', __('Choose whether this URL is an image or a video.'));
            }
        });
    }
}
