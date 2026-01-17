<?php

namespace App\Mail;

use App\Models\Reclamacion;
use Illuminate\Mail\Mailable;

class ReclamacionConfirmacion extends Mailable
{
    public function __construct(public Reclamacion $reclamacion) {}

    public function build()
    {
        return $this
            ->subject('Constancia – Libro de Reclamaciones')
            ->view('emails.reclamacion-confirmacion');
    }
}