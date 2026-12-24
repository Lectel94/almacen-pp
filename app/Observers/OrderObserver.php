<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\MilestoneNotification;
use App\Services\AuditService;

class OrderObserver
{
    protected $auditService;

    public function __construct()
    {
        $this->auditService = new AuditService();
    }

    public function created(Order $order)
    {
        $totalOrders = Order::count();

        // Definir hitos
        $milestones = [692,693,694,695, 1000, 2000, 5000, 10000];

        foreach ($milestones as $milestone) {
            if ($totalOrders == $milestone) {
                // Verificar si ya existe una notificación para este hito
                $existingNotification = MilestoneNotification::where('milestone', $milestone)
                    ->where('shown', false)
                    ->exists();

                if (!$existingNotification) {
                    try {
                        // Crear notificación en base de datos
                        $milestoneNotification = MilestoneNotification::create([
                            'total_orders' => $totalOrders,
                            'milestone' => $milestone,
                            'order_id' => $order->id,
                            'shown' => false
                        ]);

                        // ========== AUDITORÍA ==========

                        // 1. Auditoría del hito alcanzado
                        $this->auditService->logOrderMilestone(
                            milestone: $milestone,
                            totalOrders: $totalOrders,
                            order: $order,
                            description: "¡Hito empresarial alcanzado! {$milestone} órdenes procesadas"
                        );

                        // 2. Auditoría de la notificación creada
                        $this->auditService->logMilestoneNotification(
                            milestoneNotification: $milestoneNotification,
                            milestone: $milestone,
                            totalOrders: $totalOrders,
                            order: $order,
                            description: "Notificación de hito #{$milestone} registrada en el sistema"
                        );

                        // 3. Auditoría adicional para hitos importantes
                        if (in_array($milestone, [1000, 5000, 10000])) {
                            $this->auditService->logAction(
                                action: 'MAJOR_BUSINESS_MILESTONE',
                                model: $order,
                                description: "Hito empresarial significativo: {$milestone} órdenes alcanzadas",
                                oldValues: [
                                    'business_growth' => 'approaching_major_milestone',
                                    'previous_major_milestone' => $this->getPreviousMajorMilestone($milestone)
                                ],
                                newValues: [
                                    'current_milestone' => $milestone,
                                    'achievement_level' => $this->getAchievementLevel($milestone),
                                    'business_impact' => 'significant',
                                    'celebrated_at' => now()->toDateTimeString()
                                ]
                            );
                        }

                    } catch (\Exception $e) {
                        // Auditoría de error en creación de notificación de hito
                        $this->auditService->logAction(
                            action: 'MILESTONE_NOTIFICATION_FAILED',
                            description: "Error al crear notificación de hito {$milestone}: " . $e->getMessage(),
                            oldValues: [
                                'milestone' => $milestone,
                                'total_orders' => $totalOrders,
                                'order_id' => $order->id,
                                'error' => $e->getMessage()
                            ],
                            newValues: [
                                'status' => 'notification_failed',
                                'error_time' => now()->toDateTimeString()
                            ]
                        );
                    }
                } else {
                    // Auditoría para hito duplicado (ya existe notificación)
                    $this->auditService->logAction(
                        action: 'MILESTONE_ALREADY_CELEBRATED',
                        model: $order,
                        description: "Hito {$milestone} ya fue celebrado anteriormente",
                        oldValues: [
                            'milestone' => $milestone,
                            'notification_exists' => true
                        ],
                        newValues: [
                            'status' => 'already_celebrated',
                            'current_order_triggered' => $order->number
                        ]
                    );
                }
                break;
            }
        }

        // Auditoría para órdenes cercanas a hitos (opcional)
        $this->logApproachingMilestone($order, $totalOrders, $milestones);
    }

    public function deleted(Order $order)
    {
        try {
            // Contar notificaciones antes de eliminar
            $deletedCount = MilestoneNotification::where('order_id', $order->id)->count();

            // Eliminar notificaciones relacionadas
            MilestoneNotification::where('order_id', $order->id)->delete();

            // Auditoría de eliminación de notificaciones
            if ($deletedCount > 0) {
                $this->auditService->logMilestoneNotificationDeletion(
                    order: $order,
                    deletedCount: $deletedCount,
                    description: "{$deletedCount} notificaciones de hito eliminadas con orden #{$order->number}"
                );
            }

        } catch (\Exception $e) {
            // Auditoría de error en eliminación
            $this->auditService->logAction(
                action: 'MILESTONE_CLEANUP_FAILED',
                description: "Error al limpiar notificaciones de hito: " . $e->getMessage(),
                oldValues: [
                    'order_id' => $order->id,
                    'error' => $e->getMessage()
                ],
                newValues: [
                    'status' => 'cleanup_failed',
                    'error_time' => now()->toDateTimeString()
                ]
            );
        }
    }

    /**
     * Método auxiliar para registrar órdenes cercanas a hitos
     */
    private function logApproachingMilestone(Order $order, $totalOrders, $milestones)
    {
        foreach ($milestones as $milestone) {
            $difference = $milestone - $totalOrders;
            if ($difference > 0 && $difference <= 10) { // A 10 órdenes del hito
                $this->auditService->logAction(
                    action: 'APPROACHING_MILESTONE',
                    model: $order,
                    description: "Cerca del hito {$milestone} - Faltan {$difference} órdenes",
                    oldValues: [
                        'current_total' => $totalOrders,
                        'target_milestone' => $milestone,
                        'orders_needed' => $difference
                    ],
                    newValues: [
                        'progress_percentage' => round(($totalOrders / $milestone) * 100, 2),
                        'estimated_completion' => $this->calculateEstimatedCompletion($difference),
                        'milestone_approach' => 'close'
                    ]
                );
                break;
            }
        }
    }

    private function getPreviousMajorMilestone($currentMilestone)
    {
        $majorMilestones = [1000, 5000, 10000];
        $index = array_search($currentMilestone, $majorMilestones);
        return $index > 0 ? $majorMilestones[$index - 1] : null;
    }

    private function getAchievementLevel($milestone)
    {
        return match($milestone) {
            1000 => 'bronze',
            5000 => 'silver',
            10000 => 'gold',
            default => 'standard'
        };
    }

    private function calculateEstimatedCompletion($ordersNeeded)
    {
        $ordersPerDay = $this->calculateOrdersPerDay();
        return $ordersPerDay > 0 ? ceil($ordersNeeded / $ordersPerDay) : null;
    }

    private function calculateOrdersPerDay()
    {
        // Reutilizar el método del AuditService o calcular aquí
        $thirtyDaysAgo = now()->subDays(30);
        $recentOrders = Order::where('created_at', '>=', $thirtyDaysAgo)->count();

        return $recentOrders > 0 ? round($recentOrders / 30, 2) : 0;
    }
}
