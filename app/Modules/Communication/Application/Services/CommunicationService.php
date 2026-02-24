<?php

namespace App\Modules\Communication\Application\Services;

use App\Models\CommunicationLog;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class CommunicationService
{
    /**
     * Send an email and log it.
     */
    public function sendEmail(string $email, string $subject, string $message, array $metadata = [])
    {
        // Integration with Laravel Mail
        // Mail::to($email)->send(new \App\Mail\GenericSchoolMail($subject, $message));

        return \Illuminate\Support\Facades\DB::table('communication_logs')->insert([
            'id' => \Illuminate\Support\Str::uuid(),
            'school_id' => session('school_id'),
            'user_id' => auth()->id(),
            'recipient_email' => $email,
            'type' => 'email',
            'message' => $message,
            'status' => 'sent',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Send an SMS and log it. (Placeholder for actual API integration)
     */
    public function sendSMS(string $phone, string $message)
    {
        // Integration with SMS Gateway (e.g., Twilio, MSG91)
        // $response = Http::post('sms-gateway-url', [...]);

        return \Illuminate\Support\Facades\DB::table('communication_logs')->insert([
            'id' => \Illuminate\Support\Str::uuid(),
            'school_id' => session('school_id'),
            'user_id' => auth()->id(),
            'recipient_phone' => $phone,
            'type' => 'sms',
            'message' => $message,
            'status' => 'sent',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
