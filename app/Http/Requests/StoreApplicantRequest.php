<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreApplicantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|max:150',
            'phone'       => 'required|digits_between:7,15',
            'state_id'    => 'required|exists:states,id',
            'district_id' => 'required|exists:districts,id',
            'photo'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'Applicant name is required.',
            'name.max'             => 'Name must not exceed 100 characters.',
            'email.required'       => 'Email address is required.',
            'email.email'          => 'Please enter a valid email address.',
            'phone.required'       => 'Phone number is required.',
            'phone.digits_between' => 'Phone number must be between 7 and 15 digits.',
            'state_id.required'    => 'Please select a state.',
            'state_id.exists'      => 'Selected state is invalid.',
            'district_id.required' => 'Please select a district.',
            'district_id.exists'   => 'Selected district is invalid.',
            'photo.required'       => 'Photo is required.',
            'photo.image'          => 'Photo must be an image file.',
            'photo.mimes'          => 'Photo must be jpg, jpeg, png, or webp.',
            'photo.max'            => 'Photo must not exceed 2MB.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'status'  => 'error',
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}
