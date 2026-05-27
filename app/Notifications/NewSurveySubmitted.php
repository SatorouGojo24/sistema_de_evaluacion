<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Encuesta;

class NewSurveySubmitted extends Notification
{
    use Queueable;

    public $encuesta;

    public function __construct(Encuesta $encuesta)
    {
        $this->encuesta = $encuesta;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('Se ha enviado una nueva encuesta para el maestro ' . $this->encuesta->maestro->nombre . '.')
                    ->action('Ver Detalles de la Encuesta', url('/encuestas/' . $this->encuesta->id))
                    ->line('¡Gracias por usar nuestro sistema!');
    }

    public function toArray($notifiable)
    {
        return [
            // Puedes añadir datos para notificaciones de base de datos aquí
        ];
    }
}