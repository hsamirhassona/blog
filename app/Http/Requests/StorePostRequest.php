<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StorePostRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
             "title"=>["required","min:3","max:200",'unique:posts'],
            "body"=>["required"]
        ];
    }
    public function messages()
    {
        return [
            "title.required"=>"Post title is required",
            "title.unique"=>"Post must be unique",
            "body.required"=>"Post Body is required"
        ];
        
    }

}
