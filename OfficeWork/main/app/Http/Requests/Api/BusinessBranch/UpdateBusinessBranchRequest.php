<?php

namespace App\Http\Requests\Api\BusinessBranch;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBusinessBranchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            "branch_name" => "required|string|max:255|unique:business_branches,branch_name,".$this->business_branch->id,
            "main" => "boolean",
            "branch_email" => "nullable|email:rfc,dns|indisposable|unique:business_branches,branch_email,".$this->business_branch->id,
            "branch_phone" => "nullable|string|max:255|unique:business_branches,branch_phone,".$this->business_branch->id,
            "address" => "nullable|string",
            "country" => "nullable|string|max:255",
            "state" => "nullable|string|max:255",
            "city" => "nullable|string|max:255",
            "postcode" => "nullable|string|max:255",
        ];
    }
}
