<?php
// app/Notifications/AuditNotification.php

namespace App\Notifications;

use App\Models\AuditLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AuditNotification extends Notification // Removemos ShouldQueue temporalmente
{
    use Queueable;

    public $auditLog;

    public function __construct(AuditLog $auditLog)
    {
        $this->auditLog = $auditLog;
        Log::info('AuditNotification construida', ['audit_log_id' => $auditLog->id]);
    }

    public function via($notifiable)
    {
        Log::info('AuditNotification via method', [
            'notifiable_id' => $notifiable->id,
            'notifiable_type' => get_class($notifiable)
        ]);
        return ['database']; // Solo database por ahora
    }

    public function toDatabase($notifiable)
    {
        Log::info('AuditNotification toDatabase method', [
            'notifiable_id' => $notifiable->id,
            'audit_log_id' => $this->auditLog->id
        ]);

        $data = [
            'action' => $this->auditLog->action,
            'description' => $this->auditLog->description,
            'user_id' => $this->auditLog->user_id,
            'user_name' => $this->auditLog->user->name ?? 'Usuario desconocido',
            'model_type' => $this->auditLog->model_type,
            'model_id' => $this->auditLog->model_id,
            'ip_address' => $this->auditLog->ip_address,
            'created_at' => $this->auditLog->created_at->toDateTimeString(),
            'audit_log_id' => $this->auditLog->id,
        ];

        // Log para ver los datos que se intentan guardar
        Log::info('Datos de notificación:', $data);

        return $data;
    }

    public function toArray($notifiable)
    {
        return [
            'action' => $this->auditLog->action,
            'description' => $this->auditLog->description,
        ];
    }
}