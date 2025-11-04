<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMovieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:show,hide',
            'title_uk' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_uk' => 'nullable|string',
            'description_en' => 'nullable|string',
            'poster' => 'nullable|image|max:2048',
            'screenshots.*' => 'nullable|image|max:2048',
            'youtube_video_id' => 'nullable|string|max:50',
            'release_year' => 'nullable|integer|min:1900|max:2100',
            'view_start_at' => 'nullable|date',
            'view_end_at' => 'nullable|date|after_or_equal:view_start_at',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'directors' => 'nullable|array',
            'directors.*' => 'exists:people,id',
            'screenwriters' => 'nullable|array',
            'screenwriters.*' => 'exists:people,id',
            'actors' => 'nullable|array',
            'actors.*' => 'exists:people,id',
            'composers' => 'nullable|array',
            'composers.*' => 'exists:people,id',
        ];
    }
}
