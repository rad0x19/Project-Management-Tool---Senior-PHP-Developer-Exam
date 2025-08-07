<?php

/**
 * Valid Project Deadline Rule
 * 
 * @author R.A.D (Roldhan A Dasalla)
 * @email admin@rad-softwares.com
 */

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Carbon\Carbon;

class ValidProjectDeadline implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$value) {
            return; // Allow null deadlines
        }

        try {
            $deadline = Carbon::parse($value);
            $now = Carbon::now();

            // Check if deadline is in the past
            if ($deadline->isPast()) {
                $fail('The deadline must be a future date.');
                return;
            }

            // Check if deadline is too far in the future (more than 5 years)
            if ($deadline->isAfter($now->copy()->addYears(5))) {
                $fail('The deadline cannot be more than 5 years in the future.');
                return;
            }

            // Check if deadline is on a weekend (business rule)
            if ($deadline->isWeekend()) {
                $fail('The deadline should not be set on weekends. Please choose a weekday.');
                return;
            }

            // Check if deadline is within business hours (9 AM - 6 PM)
            $hour = $deadline->hour;
            if ($hour < 9 || $hour > 18) {
                $fail('The deadline should be set during business hours (9 AM - 6 PM).');
                return;
            }

        } catch (\Exception $e) {
            $fail('The deadline must be a valid date and time.');
        }
    }
}
