<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate and update the given user's profile information.
     *
     * @param  array<string, mixed>  $input
     */
    public function update(User $user, array $input): void
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'business_name' => ['required','string','max:255'],
            'address' => ['required','string','max:255'],

            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'zip_code' => ['nullable', 'string', 'max:20'],
            'business_type' => ['nullable', 'in:Sole,Owner,Partnership,Corporation'],
            'tax_id_no' => ['nullable', 'string', 'max:50'],
            'receiving_hours' => ['nullable', 'string', 'max:255'],
            'chain_stores' => ['nullable', 'in:Yes,No'],
            'zone' => ['nullable', 'string', 'max:255'],

            'phone' => ['required','string','max:20'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'photo' => ['nullable', 'mimes:jpg,jpeg,png', 'max:1024'],
        ])->validateWithBag('updateProfileInformation');

        if (isset($input['photo'])) {
            $user->updateProfilePhoto($input['photo']);
        }

        if ($input['email'] !== $user->email &&
            $user instanceof MustVerifyEmail) {
            $this->updateVerifiedUser($user, $input);
        } else {
            $user->forceFill([
                'name' => $input['name'],
                'email' => $input['email'],
                'business_name' => $input['business_name'],
                'address' => $input['address'],
                'phone' => $input['phone'],
                'city' => $input['city'],
                'state' => $input['state'],
                'zip_code' => $input['zip_code'],
                'business_type' => $input['business_type'],
                'tax_id_no' => $input['tax_id_no'],
                'receiving_hours' => $input['receiving_hours'],
                'chain_stores' => $input['chain_stores'],
                'zone' => $input['zone'],
            ])->save();
        }
    }

    /**
     * Update the given verified user's profile information.
     *
     * @param  array<string, string>  $input
     */
    protected function updateVerifiedUser(User $user, array $input): void
    {
        $user->forceFill([
            'name' => $input['name'],
            'email' => $input['email'],
            'business_name' => $input['business_name'],
            'address' => $input['address'],
            'phone' => $input['phone'],
            'city' => $input['city'],
            'state' => $input['state'],
            'zip_code' => $input['zip_code'],
            'business_type' => $input['business_type'],
            'tax_id_no' => $input['tax_id_no'],
            'receiving_hours' => $input['receiving_hours'],
            'chain_stores' => $input['chain_stores'],
            'zone' => $input['zone'],
            'email_verified_at' => null,
        ])->save();

        $user->sendEmailVerificationNotification();
    }
}
