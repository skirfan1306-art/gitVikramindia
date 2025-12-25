<?php

namespace App\Http\Controllers\Mail;

use App\Models\Employee;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmployeeMailController extends Controller
{

    public function wellcomeMail($employee, $password)
    {
        try {
            $data = [
                'name'     => $employee->name,
                'email'    => $employee->email,
                'password' => $password,
            ];
    
            Mail::send('mailTemplates.employeeWelcome', $data, function ($message) use ($employee) {
                $message->to($employee->email)
                        ->subject('Welcome ' . $employee->name ?? "User");
            });
    
            Log::info("✅ Employee welcome mail sent to: {$employee->email}");
    
        } catch (\Throwable $e) {
            Log::error('❌ Mail sending failed: ' . $e->getMessage());
        }
    }



    public function sendOtpMail($toEmail, $otp)
    {
        try {
            $data = ['otp' => $otp];

            Mail::send('mailTemplates.adminForgotOtp', $data, function ($message) use ($toEmail) {
                $message->to($toEmail)
                        ->subject('Your Password Reset OTP');
            });

            Log::info("✅ OTP mail sent to: {$toEmail}");

        } catch (\Throwable $e) {
            Log::error('❌ Mail sending failed: ' . $e->getMessage());
        }
    }

}