<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
{
    $isPatch = $this->isMethod('PATCH') || $this->isMethod('PUT');
    $mediaId = $this->route('medium') ?? $this->route('media');

    return [
        'title'          => $isPatch ? "sometimes|string|max:255|unique:media,title,{$mediaId}" : 'required|string|max:255|unique:media,title',
        'type'           => $isPatch ? 'sometimes|in:anime,manga,drama' : 'required|in:anime,manga,drama',
        'genre'          => $isPatch ? 'sometimes|string|max:100' : 'required|string|max:100',
        'total_episodes' => 'sometimes|integer|min:1',
        'rating'         => 'sometimes|numeric|min:0|max:10',
        'poster_url'     => 'nullable|url',
        'thumbnail'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        'synopsis'       => 'nullable|string',
    ];
}

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.unique'   => 'Judul media sudah terdaftar di FlipPlay.',
            'type.required'  => 'Jenis media (anime/manga/drama) wajib dipilih.',
            'type.in'        => 'Jenis media harus berupa anime, manga, atau drama.',
            'genre.required' => 'Genre wajib diisi.',
        ];
    }
}
