<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class UniqueWithBranch implements ValidationRule
{
    protected $table;
    protected $column;
    protected $branchId;

    /**
     * Create a new rule instance.
     *
     * @param  string  $table
     * @param  string  $column
     * @param  mixed   $branchId
     * @return void
     */
    public function __construct(string $table, string $column, $branchId)
    {
        $this->table = $table;
        $this->column = $column;
        $this->branchId = $branchId;
    }

    /**
     * Run the validation rule.
     *
     * @param  string  $attribute
     * @param  mixed   $value
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $exists = DB::table($this->table)
            ->where($this->column, $value)
            ->where('branch_id', $this->branchId)
            ->exists();

        if ($exists) {
            $fail("The {$attribute} has already been taken for this branch.");
        }
    }
}
