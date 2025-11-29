<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Vendor;

class UniqueEmailWithoutDeletedAt implements Rule
{
    protected ?string $errorMessage = null;

    public function passes($attribute, $value)
    {
        $vendor = Vendor::where('email', $value)->withTrashed()->first();

        if ($vendor) {
            if ($vendor->deleted_at) {
                $this->errorMessage = 'This seller has been removed.<br> If you want to restore it, write to <a href="' . route('contact_us.index') . '" style="color: blue; text-decoration: underline;">Contact Us</a>';
            } else {
                $this->errorMessage = 'This email is already registered';
            }
            return false;
        }

        return true;
    }

    public function message()
    {
        return $this->errorMessage;
    }

}
