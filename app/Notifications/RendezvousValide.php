<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RendezvousValide extends Notification
{
    use Queueable;

    protected $rdv;

    public function __construct($rdv)
    {
        $this->rdv = $rdv;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Votre rendez-vous a été validé')
            ->line('Bonjour, votre rendez-vous a été accepté par l\'administrateur.')
            ->action('Voir mes rendez-vous', url('/mes-rendezvous'))
            ->line('Merci de votre confiance !');
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Votre rendez-vous a été validé.',
            'rendezvous_id' => $this->rdv->id,
        ];
    }
}