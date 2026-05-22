<?php

namespace App\Mail;

use App\Models\Patient;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PatientGoogleRegistrationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Patient $patient)
    {
    }

    public function build(): self
    {
        return $this
            ->subject('Selamat Datang di Portal Pasien Halo Bidan')
            ->view('emails.patient-google-registration');
    }
}
