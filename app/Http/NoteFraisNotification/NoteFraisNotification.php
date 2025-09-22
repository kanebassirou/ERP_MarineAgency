<?php
// app/Notifications/NoteFraisNotification.php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\NoteFrais;

class NoteFraisNotification extends Notification
{
    use Queueable;

    protected $noteFrais;
    protected $action;

    public function __construct(NoteFrais $noteFrais, $action)
    {
        $this->noteFrais = $noteFrais;
        $this->action = $action;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $subject = 'Note de frais ' . $this->action;
        
        return (new MailMessage)
                    ->subject($subject)
                    ->greeting('Bonjour ' . $notifiable->name)
                    ->line('La note de frais N°' . $this->noteFrais->numero . ' a été ' . $this->action)
                    ->line('Employé: ' . $this->noteFrais->employe->nom_complet)
                    ->line('Montant: ' . number_format($this->noteFrais->montant_ttc, 2, ',', ' ') . ' €')
                    ->line('Description: ' . $this->noteFrais->description)
                    ->action('Voir la note de frais', url('/notes-frais'))
                    ->line('Merci!');
    }

    public function toArray($notifiable)
    {
        return [
            'note_frais_id' => $this->noteFrais->id,
            'numero' => $this->noteFrais->numero,
            'action' => $this->action,
            'employe' => $this->noteFrais->employe->nom_complet,
            'montant' => $this->noteFrais->montant_ttc,
            'message' => 'La note de frais N°' . $this->noteFrais->numero . ' a été ' . $this->action
        ];
    }
}