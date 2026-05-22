<?php

namespace App\Http\Requests\EducationArticle;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreEducationArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        return [
            'bidan_id' => ['required', 'uuid', 'exists:public.bidan,id'],
            'judul' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:edukasi,slug'],
            'kategori' => ['required', Rule::in([
                'nutrisi ibu hamil',
                'tanda bahaya kehamilan',
                'ANC',
                'persiapan persalinan',
                'tablet Fe',
                'gaya hidup sehat',
                'perawatan kehamilan',
            ])],
            'ringkasan' => ['required', 'string', 'max:500'],
            'isi' => ['required', 'string'],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('slug') && $this->filled('judul')) {
            $this->merge(['slug' => Str::slug($this->string('judul'))]);
        }
    }
}
