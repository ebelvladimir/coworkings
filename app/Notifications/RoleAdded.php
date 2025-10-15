<?php

namespace App\Notifications;

use App\Models\Coworkings\Coworking;
use App\Models\Partner;
use App\Models\Role;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RoleAdded extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Role $role,
        public $params
    )
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $array = [
            'title' => 'Вам предоставлен доступ',
            'description' => ''
        ];
        if (isset($this->params['coworking_id'])) {
            $array['description'] .= 'Коворкинг "' . Coworking::find($this->params['coworking_id'])->name . '"';
        } else if (isset($this->params['partner_id'])) {
            $array['description'] .= 'Партнёр "' . Partner::find($this->params['partner_id'])->name . '"';
        } else {
            $array['description'] .= 'Вы назначены администратором системы';
        }
        return $array;
    }
}
