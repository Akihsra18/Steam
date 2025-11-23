<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JeuRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom' => 'required|min:3|max:100',
            'genre_id' => 'required',
            'developpeur' => 'required|min:3|max:100',
            'photo' => 'required|image|mimes:png,jpeg,jpg,gif|max:4096',
            'showPhoto1' => 'required|image|mimes:png,jpeg,jpg,gif|max:4096',
            'showPhoto2' => 'required|image|mimes:png,jpeg,jpg,gif|max:4096',
            'showPhoto3' => 'required|image|mimes:png,jpeg,jpg,gif|max:4096',
            'showVideo' => 'required|mimes:webm,mp4|max:4096',
            'description' => 'required|max:2048',
            'joueursSimultaneParM' => 'required|decimal:1',
            'rating' => 'required',
            'size' => 'required',
            'dateDeSortie' => 'required|date',
        ];
    }

    public function messages()
    {
        return [
            'nom.required' => 'The name is required',
            'genre_id.required' => 'The genre is required',
            'nom.min' => 'The name must have more than 3 characters',
            'nom.max' => 'The name must be less than 100 characters',
            'developpeur.required' => 'The developer is required',
            'developpeur.min' => 'The developer must have more than 3 characters',
            'developpeur.max' => 'The developer must be less than 100 characters',
            'photo.required' => 'The image is required',
            'photo.mimes' => 'The type of file is not recognized (png, jpg, gif)',
            'photo.max' => 'The size of the image cannot exceed 4096KB',
            'showPhoto1.required' => 'The image is required',
            'showPhoto1.mimes' => 'The type of file is not recognized (png, jpg, gif)',
            'showPhoto1.max' => 'The size of the image cannot exceed 4096KB',
            'showPhoto2.required' => 'The image is required',
            'showPhoto2.mimes' => 'The type of file is not recognized (png, jpg, gif)',
            'showPhoto2.max' => 'The size of the image cannot exceed 4096KB',
            'showPhoto3.required' => 'The image is required',
            'showPhoto3.mimes' => 'The type of file is not recognized (png, jpg, gif)',
            'showPhoto3.max' => 'The size of the image cannot exceed 4096KB',
            'showVideo.required' => 'The video is required',
            'showVideo.mimes' => 'The type of file is not recognized (webm,mp4)',
            'showVideo.max' => 'The size of the video cannot exceed 4096KB',
            'description.required' => 'The description is required',
            'description.max' => 'The description must be less than 2048 characters',
            'joueursSimultaneParM.required' => 'The peak number of simultaneous players is required',
            'joueursSimultaneParM.decimal' => 'The number of simultaneous players must be rounded to one decimal place',
            'rating.required' => 'The rating is required',
            'size.required' => 'The size is required',
            'dateDeSortie.required' => 'The release date is required',
            'dateDeSortie.date' => 'The release date must have a date format',
        ];
    }
}
