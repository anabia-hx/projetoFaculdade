<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Order;

class OrderStatusUpdated extends Notification
{
    use Queueable;

    public $order;
    public $status;

    /**
     * Create a new notification instance.
     *
     * @param Order $order
     * @param string $status
     */
    public function __construct(Order $order, $status)
    {
        $this->order = $order;
        $this->status = $status;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  object  $notifiable
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  object  $notifiable
     * @return MailMessage
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Atualização de Status do Pedido')  // Assunto do e-mail
            ->line('O status do seu pedido foi atualizado para: ' . $this->status)  // Mensagem com o status
            ->action('Ver Pedido', url('/orders/' . $this->order->id))  // Link para visualizar o pedido
            ->line('Obrigado por usar nossa plataforma!');  // Mensagem de agradecimento
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  object  $notifiable
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'status' => $this->status,
            'message' => 'O status do seu pedido foi atualizado para: ' . $this->status,
        ];
    }
}
