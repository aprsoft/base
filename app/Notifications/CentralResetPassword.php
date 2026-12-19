<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;

class CentralResetPassword extends ResetPassword
{
    protected function resetUrl($notifiable)
    {
        return route('central.password.reset', ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()]);
    }
}
