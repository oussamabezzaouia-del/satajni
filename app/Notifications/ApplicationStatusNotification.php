<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApplicationStatusNotification extends Notification
{
    use Queueable;

    public function __construct(private Application $application)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $internship = $this->application->internship;
        $accepted = $this->application->status === 'accepted';

        return [
            'title' => $accepted ? 'Candidature acceptée' : 'Candidature refusée',
            'message' => $accepted
                ? 'Votre candidature pour « '.$internship->title.' » a été acceptée.'
                : 'Votre candidature pour « '.$internship->title.' » a été refusée.',
            'application_id' => $this->application->id,
            'internship_id' => $internship->id,
            'status' => $this->application->status,
        ];
    }
}
