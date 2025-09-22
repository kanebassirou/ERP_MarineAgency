<?php
// app/Jobs/EnvoyerEmailTacheAssignee.php

namespace App\Jobs;

use App\Models\Tache;
use App\Mail\TacheAssignee;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EnvoyerEmailTacheAssignee implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $tache;

    /**
     * Nombre de tentatives
     */
    public $tries = 3;

    /**
     * Délai d'attente en secondes
     */
    public $timeout = 60;

    public function __construct(Tache $tache)
    {
        $this->tache = $tache;
    }

    public function handle()
    {
        try {
            // Charger les relations nécessaires
            $this->tache->load(['employe', 'assigneur']);
            
            // Envoyer l'email
            Mail::to($this->tache->employe->email)
                ->send(new TacheAssignee($this->tache));
                
            Log::info("Email envoyé avec succès pour la tâche {$this->tache->id} à {$this->tache->employe->email}");
            
        } catch (\Exception $e) {
            Log::error("Erreur envoi email pour la tâche {$this->tache->id}: " . $e->getMessage());
            
            // Relancer l'exception pour que le job soit marqué comme échoué
            throw $e;
        }
    }

    public function failed(\Exception $exception)
    {
        Log::error("Job d'envoi d'email échoué pour la tâche {$this->tache->id}: " . $exception->getMessage());
    }
}