<?php

namespace App\Services;

class SmsService
{
    public function send($phone, $message)
    {
        // Real SMS API ke liye yahan Twilio/Vonage code hoga
        // Example with Twilio (uncomment when ready):
        // $twilio = new \Twilio\Rest\Client(env('TWILIO_SID'), env('TWILIO_TOKEN'));
        // $twilio->messages->create($phone, ['from' => env('TWILIO_FROM'), 'body' => $message]);
        
        // For now, log the SMS
        \Illuminate\Support\Facades\Log::info("SMS to {$phone}: {$message}");
        
        return true;
    }
}