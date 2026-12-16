<?php

namespace App\Modules\Medical\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage_services') ?? false;
    }

    public function rules(): array
    {
        return [
            'parent_id' => ['nullable', 'integer', 'exists:services,id'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string'],
            'show_in_slider_unggulan' => ['nullable', 'boolean'],
            'show_in_slider_penawaran' => ['nullable', 'boolean'],
            'offer_title' => ['nullable', 'string', 'max:255'],
            'tag' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'facilities_text' => ['nullable', 'string'],
            'facilities_json' => ['nullable', 'string'],
            'procedures_text' => ['nullable', 'string'],
            'photo_mode' => ['nullable', 'string', 'in:both,normal,360,same'],
            'image_card' => ['nullable', 'string', 'max:1000'],
            'image_card_file' => ['nullable', 'image', 'max:15360'],
            'remove_image_card' => ['nullable', 'boolean'],
            'image' => ['nullable', 'string', 'max:1000'],
            'image_file' => ['nullable', 'image', 'max:15360'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['nullable', 'string', 'max:1000'],
            'gallery_files' => ['nullable', 'array'],
            'gallery_files.*' => ['nullable', 'image', 'max:15360'],
            'existing_gallery' => ['nullable', 'array'],
            'existing_gallery.*' => ['nullable', 'string', 'max:1000'],
            'deleted_gallery' => ['nullable', 'array'],
            'deleted_gallery.*' => ['nullable', 'string', 'max:1000'],
            'image_360' => ['nullable', 'string', 'max:1000'],
            'image_360_file' => ['nullable', 'image', 'max:15360'],
            'gallery_360_files' => ['nullable', 'array'],
            'gallery_360_files.*' => ['nullable', 'image', 'max:15360'],
            'gallery_360_new_labels' => ['nullable', 'array'],
            'gallery_360_new_labels.*' => ['nullable', 'string', 'max:120'],
            'existing_gallery_360' => ['nullable', 'array'],
            'existing_gallery_360.*' => ['nullable', 'string', 'max:1000'],
            'existing_gallery_360_labels' => ['nullable', 'array'],
            'existing_gallery_360_labels.*' => ['nullable', 'string', 'max:120'],
            'deleted_gallery_360' => ['nullable', 'array'],
            'deleted_gallery_360.*' => ['nullable', 'string', 'max:1000'],
            'image_same' => ['nullable', 'string', 'max:1000'],
            'image_same_file' => ['nullable', 'image', 'max:15360'],
            'remove_image' => ['nullable', 'boolean'],
            'remove_image_360' => ['nullable', 'boolean'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
