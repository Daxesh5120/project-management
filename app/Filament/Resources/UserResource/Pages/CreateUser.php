<?php
namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Carbon;
// use App\Notifications\AdminCreatedUserNotification;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        $data['type'] = 'db';

        // Generate a secure random password
        $plainPassword = Str::random(12);
        $data['password'] = bcrypt($plainPassword);

        $user = static::getModel()::create($data);

        // Generate signed verification URL (valid for 60 minutes)
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            [
                'id' => $user->getKey(),
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );

        // Send custom email with password and verification link
        // $user->notify(new AdminCreatedUserNotification($plainPassword, $verificationUrl));

        return $user;
    }
}