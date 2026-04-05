<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRegistrationRequest;
use App\Mail\StudentRegistrationAdminNotification;
use App\Mail\StudentRegistrationParentConfirmation;
use App\Models\StudentRegistration;
use Illuminate\Support\Facades\Mail;

class RegistrationController extends Controller
{
    public function store(StoreStudentRegistrationRequest $request)
    {
        $registration = StudentRegistration::create([
            ...$request->validated(),
            'status' => 'new',
        ]);

        $adminEmail = config('mail.from.address');
        if ($adminEmail) {
            Mail::to($adminEmail)->send(new StudentRegistrationAdminNotification($registration));
        }

        Mail::to($registration->parent_email)->send(new StudentRegistrationParentConfirmation($registration));

        return redirect()->route('kontak')->with('status', 'Pendaftaran berhasil dikirim. Silakan cek email untuk konfirmasi.');
    }
}
