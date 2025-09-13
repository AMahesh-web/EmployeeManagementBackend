<?php

namespace Modules\EmployeeManagement\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class updateFormRequest extends FormRequest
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
            'empid'=>"required|string",
            'phone' => [
            'required',
            'string',
            'regex:/^[0-9]{10}$/',
            Rule::unique('employee', 'phone')->ignore($this->empid, 'empid'),
        ],

            'designation'=>"required|in:Intern,Associate,Senior,Manager",
            'monthly_salary_package'=>"required|numeric|min:0"   
            
        ];
    }
}
