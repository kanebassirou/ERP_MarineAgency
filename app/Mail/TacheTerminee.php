<?php
// app/Mail/TacheTerminee.php

namespace App\Mail;

use App\Models\Tache;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TacheTerminee extends Mailable
{
    use Queueable, SerializesModels;

    public $tache;

    public function __construct(Tache $tache)
    {
        $this->tache = $tache;
    }

    public function build()
    {
        return $this->view('emails.tache-terminee')
                    ->subject('Tâche terminée : ' . $this->tache->titre)
                    ->with([
                        'tache' => $this->tache,
                        'employe' => $this->tache->employe,
                        'assigneur' => $this->tache->assigneur
                    ]);
    }
}