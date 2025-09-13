<?php

namespace Modules\EmployeeManagement\app\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class addFormRequest extends FormRequest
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
            'name'=>"required|string",
            'email'=>"required|email|unique:employee,email",
            'phone'=>"required|string|unique:employee,phone|regex:/^[0-9]{10}$/",
            'designation'=>"required|in:Intern,Associate,Senior,Manager",
            'monthly_salary_package'=>"required|numeric|min:0"   
        ];
    }
}
