<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use App\Enums\RealEstateType;

class StoreRealEstateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Prepare data before validation
     */
    protected function prepareForValidation(): void
    {
        if ($this->country) {
            $this->merge([
                'country' => strtoupper($this->country),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],',
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'real_state_type' => [
                'required',
                Rule::in([
                    'house',
                    'department',
                    'land',
                    'commercial_ground'
                ]),
            ],

            'street' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'external_number' => [
                'required',
                'regex:/^[A-Za-z0-9\-]{1,12}$/'
            ],

            'internal_number' => [
                'nullable',
                'regex:/^[A-Za-z0-9\-\s]+$/'
            ],

            'neighborhood' => [
                'required',
                'string',
                'min:1',
                'max:128',
            ],

            'city' => [
                'required',
                'string',
                'min:1',
                'max:64',
            ],

            'country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/'
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0'
            ],

            'bathrooms' => [
                'required',
                'numeric',
                'min:0'
            ],

            'comments' => [
                'nullable',
                'string',
                'max:128'
            ],
        ];
    }
}
