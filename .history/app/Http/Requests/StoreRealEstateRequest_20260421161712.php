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
            ]
        ];
    }

    /**
     * Conditional Business Rules
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            $type = $this->real_state_type;

            if (
                in_array($type, [
                    'department',
                    'commercial_ground'
                ]) &&
                empty($this->internal_number)
            ) {
                $validator->errors()->add(
                    'internal_number',
                    'Internal number is required for department or commercial ground.'
                );
            }
      
            if (
                !in_array($type, [
                    'land',
                    'commercial_ground'
                ]) &&
                $this->bathrooms == 0
            ) {
                $validator->errors()->add(
                    'bathrooms',
                    'Bathrooms cannot be zero for this property type.'
                );
            }

        });

        /**
     * Custom Messages
     */
    public function messages(): array
    {
        return [

            'external_number.regex' =>
                'External number must contain only letters, numbers, and dash (-).',

            'internal_number.regex' =>
                'Internal number allows letters, numbers, dash (-) and spaces.',

            'country.regex' =>
                'Country must follow ISO Alpha-2 format (Example: IN, US).',

        ];
    }
}
✅ Business Rules Covered

This request correctly implements:

✔ Required Fields
name
real_state_type
street
external_number
neighborhood
city
country
rooms
bathrooms
✔ Conditional Rules

Internal number required if:

department
commercial_ground
✔ Bathroom Rule
bathrooms = 0 allowed only for:

land
commercial_ground
✔ Country Validation

ISO Alpha-2 format:

IN
US
MX
FR
✅ Example Valid Request
{
  "name": "Luxury Villa",
  "real_state_type": "house",
  "street": "Palm Street",
  "external_number": "A-102",
  "neighborhood": "Downtown",
  "city": "Mumbai",
  "country": "IN",
  "rooms": 4,
  "bathrooms": 3,
  "comments": "Sea facing villa"
}
❌ Example Validation Error
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "internal_number": [
      "Internal number is required for department or commercial ground."
    ]
  }
}
✅ Controller Usage
use App\Http\Requests\StoreRealEstateRequest;

public function store(StoreRealEstateRequest $request)
{
    $data = $request->validated();

    $realEstate =
        $this->service->store($data);

    return $this->successResponse(
        $realEstate,
        'Real estate created successfully',
        201
    );
}
⭐ Next Important Files You Should Build

To fully complete the challenge, you should now create:

php artisan make:resource RealEstateResource
php artisan make:factory RealEstateFactory
php artisan make:seeder RealEstateSeeder
php artisan make:test RealEstateFeatureTest
If You're Building the Full Challenge

I can generate next:

✅ RealEstateResource
✅ RealEstateFactory
✅ RealEstateSeeder (20 records)
✅ Feature Test (CRUD)
✅ Migration with Soft Delete

Just say:

"generate factory and seeder"
    }
}
