<?php
// app/Console/Commands/TestNotification.php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\AuditNotification;
use App\Models\AuditLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Notifications\DatabaseNotification;

class TestNotification extends Command
{
    protected $signature = 'test:notification';
    protected $description = 'Test notification system';

    public function handle()
    {
        $admin = User::role('Admin')->first();
        
        if (!$admin) {
            $this->error('No se encontró un usuario Admin');
            return;
        }

        $auditLog = AuditLog::latest()->first();
        
        if (!$auditLog) {
            $this->error('No hay audit logs');
            return;
        }

        $this->info("Enviando notificación a: {$admin->name}");
        $this->info("AuditLog ID: {$auditLog->id}");
        
        // Verificar notificaciones antes
        $beforeCount = $admin->notifications()->count();
        $this->info("Notificaciones antes: {$beforeCount}");

        // Verificar la tabla directamente
        $tableCount = DB::table('notifications')->count();
        $this->info("Total en tabla notifications: {$tableCount}");

        try {
            // Método 1: Usar el sistema de notificaciones
            $admin->notify(new AuditNotification($auditLog));
            
            // Forzar el guardado inmediato
            $admin->load('notifications');
            
            // Verificar después
            $afterCount = $admin->notifications()->count();
            $this->info("Notificaciones después: {$afterCount}");

            // Método 2: Crear manualmente en la tabla
            $this->info("--- Probando inserción manual ---");
            
            $manualNotification = DB::table('notifications')->insertGetId([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'type' => 'App\Notifications\AuditNotification',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $admin->id,
                'data' => json_encode([
                    'action' => 'TEST_MANUAL',
                    'description' => 'Notificación manual de prueba',
                    'user_id' => 1,
                    'user_name' => 'Usuario Test',
                    'audit_log_id' => $auditLog->id,
                ]),
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->info("Inserción manual ID: {$manualNotification}");
            
            // Verificar nuevamente
            $finalCount = $admin->notifications()->count();
            $this->info("Notificaciones finales: {$finalCount}");

            $tableCountFinal = DB::table('notifications')->count();
            $this->info("Total final en tabla notifications: {$tableCountFinal}");

            // Listar todas las notificaciones
            $notifications = DB::table('notifications')->get();
            $this->info("Notificaciones en BD:");
            foreach ($notifications as $notification) {
                $this->info("- ID: {$notification->id}, Type: {$notification->type}, Notifiable: {$notification->notifiable_type}:{$notification->notifiable_id}");
            }
            
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            $this->error('Trace: ' . $e->getTraceAsString());
        }
    }
}