<?php
// app/Services/AuditService.php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use App\Notifications\AuditNotification;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;

class AuditService
{
    /**
     * Verificar si se debe auditar según el rol del usuario
     */
    private function shouldAudit()
    {
        $user = Auth::user();

        if (!$user) {
            Log::warning('Usuario no autenticado en shouldAudit');
            return false;
        }

        $allowedRoles = ['Admin', 'Almacen', 'Vendedor'];
        $shouldAudit = $user->hasAnyRole($allowedRoles);

        Log::info('shouldAudit resultado', [
            'user_id' => $user->id,
            'user_roles' => $user->getRoleNames()->toArray(),
            'allowed_roles' => $allowedRoles,
            'should_audit' => $shouldAudit
        ]);

        return $shouldAudit;
    }

    /**
     * Verificar si se debe notificar a los Admin
     */
    private function shouldNotifyAdmins()
    {
        $user = Auth::user();

        if (!$user) {
            Log::warning('Usuario no autenticado en shouldNotifyAdmins');
            return false;
        }

        $shouldNotify = $user->hasAnyRole(['Vendedor', 'Almacen']);

        Log::info('shouldNotifyAdmins resultado', [
            'user_id' => $user->id,
            'user_roles' => $user->getRoleNames()->toArray(),
            'shouldNotify' => $shouldNotify
        ]);

        return $shouldNotify;
    }

    /**
     * Notificar a los usuarios Admin
     */
    private function notifyAdmins(AuditLog $auditLog = null)
    {
        if (!$auditLog) {
            Log::warning('notifyAdmins llamado con auditLog nulo');
            return;
        }

        Log::info('notifyAdmins llamado', [
            'audit_log_id' => $auditLog->id,
            'shouldNotify' => $this->shouldNotifyAdmins()
        ]);

        if (!$this->shouldNotifyAdmins()) {
            Log::warning('No se debe notificar a admins para este usuario');
            return;
        }

        // Obtener todos los usuarios con rol Admin
        $admins = User::role('Admin')->get();

        Log::info('Admins encontrados', [
            'count' => $admins->count(),
            'admin_ids' => $admins->pluck('id')->toArray()
        ]);

        // Enviar notificación a cada Admin
        foreach ($admins as $admin) {
            try {
                Log::info('Enviando notificación a admin', [
                    'admin_id' => $admin->id,
                    'admin_name' => $admin->name
                ]);

                // Verificar si el usuario puede recibir notificaciones
                if (method_exists($admin, 'notify')) {
                    $admin->notify(new AuditNotification($auditLog));
                    Log::info('Notificación enviada exitosamente', ['admin_id' => $admin->id]);
                } else {
                    Log::error('El usuario no tiene método notify', ['admin_id' => $admin->id]);
                }

            } catch (Exception $e) {
                Log::error('Error enviando notificación: ' . $e->getMessage(), [
                    'admin_id' => $admin->id,
                    'error' => $e->getTraceAsString()
                ]);
            }
        }

        Log::info('Proceso de notificación completado');
    }

    /**
     * Auditoría genérica para cualquier acción
     */
    public function logAction($action, $model = null, $description = null, $oldValues = null, $newValues = null, $modelType = null, $modelId = null)
    {
        Log::info('logAction llamado', [
            'action' => $action,
            'user_id' => Auth::id(),
            'shouldAudit' => $this->shouldAudit()
        ]);

        if (!$this->shouldAudit()) {
            Log::warning('Auditoría no permitida para este usuario');
            return null;
        }

        // Limitar el tamaño de los datos para evitar problemas de almacenamiento
        if (is_array($oldValues)) {
            $oldValues = $this->limitArraySize($oldValues);
        }

        if (is_array($newValues)) {
            $newValues = $this->limitArraySize($newValues);
        }

        $data = [
            'user_id' => Auth::id(),
            'action' => $action,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'url' => Request::fullUrl(),
        ];

        // Si se proporciona un modelo, agregar información del modelo
        if ($model) {
            $data['model_type'] = get_class($model);
            $data['model_id'] = $model->getKey();
        }
        // Si no hay modelo pero se proporciona tipo e ID manualmente
        elseif ($modelType && $modelId) {
            $data['model_type'] = $modelType;
            $data['model_id'] = $modelId;
        }

        try {
            $auditLog = AuditLog::create($data);

            Log::info('AuditLog creado en BD', [
                'id' => $auditLog->id,
                'action' => $auditLog->action
            ]);

            // Notificar a los Admin si corresponde
            $this->notifyAdmins($auditLog);

            return $auditLog;

        } catch (Exception $e) {
            Log::error('Error creando AuditLog: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Método específico para eliminaciones
     */
    public function logDeletion($model, $description = null, $additionalData = [])
    {
        Log::info('logDeletion llamado', [
            'model_type' => get_class($model),
            'model_id' => $model->getKey(),
            'description' => $description
        ]);

        if (!$model) {
            Log::warning('logDeletion llamado con modelo nulo');
            return null;
        }

        $modelClass = get_class($model);
        $modelId = $model->getKey();

        // Capturar datos del modelo antes de eliminar
        $modelData = $this->extractModelData($model);

        // Descripción por defecto si no se proporciona
        $description = $description ?? "{$modelClass} #{$modelId} eliminado por " . Auth::user()->name;

        // Combinar datos del modelo con datos adicionales
        $oldValues = array_merge($modelData, $additionalData);

        $newValues = [
            'status' => 'deleted',
            'deleted_by' => Auth::user()->name,
            'deleted_by_id' => Auth::id(),
            'deleted_at' => now()->toDateTimeString(),
            'deletion_ip' => Request::ip()
        ];

        return $this->logAction(
            action: 'DELETED',
            modelType: $modelClass,
            modelId: $modelId,
            description: $description,
            oldValues: $oldValues,
            newValues: $newValues
        );
    }

    /**
     * Método específico para eliminaciones de usuarios
     */
    public function logUserDeletion($user, $description = null)
    {
        Log::info('logUserDeletion llamado', [
            'user_id' => $user->id,
            'user_name' => $user->name
        ]);

        if (!$user) {
            Log::warning('logUserDeletion llamado con usuario nulo');
            return null;
        }

        // Datos específicos para usuarios
        $userData = [
            'user_info' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'business_name' => $user->business_name,
                'phone' => $user->phone,
                'address' => $user->address,
                'email_verified_at' => $user->email_verified_at?->toDateTimeString(),
                'created_at' => $user->created_at->toDateTimeString(),
                'updated_at' => $user->updated_at->toDateTimeString()
            ],
            'roles' => $user->getRoleNames()->toArray(),
            'permissions' => $user->getAllPermissions()->pluck('name')->toArray()
        ];

        $description = $description ?? "Usuario '{$user->name}' ({$user->email}) eliminado por " . Auth::user()->name;

        return $this->logDeletion(
            model: $user,
            description: $description,
            additionalData: $userData
        );
    }

    /**
     * Método específico para creaciones
     */
    public function logCreation($model, $description = null, $additionalData = [])
    {
        Log::info('logCreation llamado', [
            'model_type' => get_class($model),
            'model_id' => $model->getKey(),
            'description' => $description
        ]);

        if (!$model) {
            Log::warning('logCreation llamado con modelo nulo');
            return null;
        }

        $modelClass = get_class($model);
        $modelId = $model->getKey();

        // Capturar datos del modelo recién creado
        $modelData = $this->extractModelData($model);

        // Descripción por defecto si no se proporciona
        $description = $description ?? "{$modelClass} #{$modelId} creado por " . Auth::user()->name;

        // Combinar datos del modelo con datos adicionales
        $newValues = array_merge($modelData, $additionalData);

        $oldValues = [
            'status' => 'non_existent',
            'created_by' => Auth::user()->name,
            'creation_time' => now()->toDateTimeString()
        ];

        return $this->logAction(
            action: 'CREATED',
            model: $model,
            description: $description,
            oldValues: $oldValues,
            newValues: $newValues
        );
    }

    /**
     * Método específico para creación de usuarios
     */
    public function logUserCreation($user, $description = null, $roleAssigned = null)
    {
        Log::info('logUserCreation llamado', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'role_assigned' => $roleAssigned
        ]);

        if (!$user) {
            Log::warning('logUserCreation llamado con usuario nulo');
            return null;
        }

        // Datos específicos para usuarios
        $userData = [
            'user_info' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'business_name' => $user->business_name,
                'phone' => $user->phone,
                'address' => $user->address,
                'city' => $user->city,
                'state' => $user->state,
                'zip_code' => $user->zip_code,
                'business_type' => $user->business_type,
                'tax_id_no' => $user->tax_id_no,
                'receiving_hours' => $user->receiving_hours,
                'chain_stores' => $user->chain_stores,
                'zone' => $user->zone,
                'created_at' => $user->created_at->toDateTimeString(),
                'updated_at' => $user->updated_at->toDateTimeString()
            ],
            'roles' => $user->getRoleNames()->toArray(),
            'initial_role' => $roleAssigned ?? 'Guest'
        ];

        $description = $description ?? "Usuario '{$user->name}' ({$user->email}) creado por " . Auth::user()->name;

        return $this->logCreation(
            model: $user,
            description: $description,
            additionalData: $userData
        );
    }

    /**
     * Método específico para cambios de rol con notificación
     */
    public function logRoleChange($user, $oldRole, $newRole, $description = null)
    {
        Log::info('logRoleChange llamado', [
            'user_id' => $user->id,
            'old_role' => $oldRole ? $oldRole->name : 'Sin rol',
            'new_role' => $newRole->name
        ]);

        $oldValues = [
            'role_id' => $oldRole ? $oldRole->id : null,
            'role_name' => $oldRole ? $oldRole->name : 'Sin rol'
        ];

        $newValues = [
            'role_id' => $newRole->id,
            'role_name' => $newRole->name
        ];

        $defaultDescription = $description ?? "Rol de usuario {$user->name} cambiado de '{$oldValues['role_name']}' a '{$newValues['role_name']}'";

        $auditLog = $this->logAction(
            action: 'USER_ROLE_UPDATED',
            model: $user,
            description: $defaultDescription,
            oldValues: $oldValues,
            newValues: $newValues
        );

        // Verificar si se creó el auditLog antes de usarlo
        if (!$auditLog) {
            Log::warning('No se pudo crear el AuditLog');
            return null;
        }

        Log::info('AuditLog creado', [
            'audit_log_id' => $auditLog->id,
            'action' => 'USER_ROLE_UPDATED'
        ]);

        return $auditLog;
    }

    /**
     * Método específico para actualizaciones
     */
    public function logUpdate($model, $oldValues, $newValues, $description = null)
    {
        Log::info('logUpdate llamado', [
            'model_type' => get_class($model),
            'model_id' => $model->getKey(),
            'description' => $description
        ]);

        if (!$model) {
            Log::warning('logUpdate llamado con modelo nulo');
            return null;
        }

        $description = $description ?? "{$modelClass} #{$modelId} actualizado por " . Auth::user()->name;

        return $this->logAction(
            action: 'UPDATED',
            model: $model,
            description: $description,
            oldValues: $oldValues,
            newValues: $newValues
        );
    }

    /**
     * Extraer datos del modelo para auditoría
     */
    private function extractModelData($model)
    {
        $data = [];

        try {
            // Obtener atributos del modelo
            $attributes = $model->getAttributes();

            foreach ($attributes as $key => $value) {
                // Excluir campos sensibles
                if (!in_array($key, ['password', 'remember_token', 'api_token', 'email_verified_at'])) {
                    // Convertir fechas a string
                    if ($value instanceof \DateTime) {
                        $data[$key] = $value->toDateTimeString();
                    } else {
                        $data[$key] = $value;
                    }
                }
            }

            // Información adicional para usuarios
            if ($model instanceof \App\Models\User) {
                $data['roles'] = $model->getRoleNames()->toArray();
                try {
                    $data['permissions'] = $model->getAllPermissions()->pluck('name')->toArray();
                } catch (Exception $e) {
                    Log::warning('Error obteniendo permisos del usuario: ' . $e->getMessage());
                    $data['permissions'] = [];
                }
            }

        } catch (Exception $e) {
            Log::error('Error extrayendo datos del modelo: ' . $e->getMessage());
        }

        return $data;
    }

    /**
     * Limitar el tamaño de arrays para evitar datos demasiado grandes
     */
    private function limitArraySize($array, $maxItems = 50)
    {
        if (count($array) > $maxItems) {
            $limitedArray = array_slice($array, 0, $maxItems, true);
            $limitedArray['_truncated'] = 'Se truncaron ' . (count($array) - $maxItems) . ' elementos';
            return $limitedArray;
        }

        return $array;
    }


    // Agrega estos métodos a tu App\Services\AuditService.php

    /**
     * Método específico para creación de órdenes
     */
    public function logOrderCreation($order, $orderDetails, $stockUpdates, $cartItems, $description = null)
    {
        Log::info('logOrderCreation llamado', [
            'order_id' => $order->id,
            'order_number' => $order->number,
            'order_details_count' => count($orderDetails)
        ]);

        // Preparar datos antes de crear la orden
        $auditDataBefore = [
            'cart_items' => array_map(function($item) {
                return [
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['product']->price // Ajusta según tu lógica de precios
                ];
            }, $cartItems),
            'subtotal' => $order->total + ($order->discount_amount ?? 0) - ($order->shipping_cost ?? 0),
            'shipping_cost' => $order->shipping_cost ?? 0,
            'discount_amount' => $order->discount_amount ?? 0,
            'total' => $order->total,
            'customer_id' => $order->user_id,
            'coupon_applied' => $order->coupon_code,
            'form_data' => [
                'first_name' => $order->first_name,
                'last_name' => $order->last_name,
                'company_name' => $order->company_name,
                'address' => $order->address,
                'city' => $order->city,
                'country' => $order->country,
                'postcode' => $order->postcode,
                'mobile' => $order->mobile,
                'email' => $order->email,
                'notes' => $order->notes,
            ]
        ];

        // Preparar datos después de crear la orden
        $auditDataAfter = [
            'order_created' => [
                'id' => $order->id,
                'number' => $order->number,
                'total' => $order->total,
                'status_id' => $order->status_id,
                'coupon_code' => $order->coupon_code,
                'discount_amount' => $order->discount_amount,
                'created_at' => $order->created_at->toDateTimeString(),
            ],
            'order_details' => array_map(function($detail) {
                return [
                    'product_id' => $detail->product_id,
                    'quantity' => $detail->quantity,
                    'unit_price' => $detail->unit_price,
                    'total_price' => $detail->total_price,
                ];
            }, $orderDetails),
            'stock_updates' => $stockUpdates,
            'order_details_count' => count($orderDetails),
            'created_by' => Auth::user()->name,
            'creation_time' => now()->toDateTimeString()
        ];

        $description = $description ?? "Orden #{$order->number} creada exitosamente para {$order->first_name} {$order->last_name}";

        return $this->logAction(
            action: 'ORDER_CREATED',
            model: $order,
            description: $description,
            oldValues: $auditDataBefore,
            newValues: $auditDataAfter
        );
    }

    /**
     * Método específico para creación de facturas
     */
    public function logInvoiceCreation($invoice, $order, $description = null)
    {
        Log::info('logInvoiceCreation llamado', [
            'invoice_id' => $invoice->id,
            'order_id' => $order->id,
            'order_number' => $order->number
        ]);

        $invoiceData = [
            'invoice_info' => [
                'id' => $invoice->id,
                'order_id' => $invoice->order_id,
                'issued_date' => $invoice->issued_date,
                'total_amount' => $invoice->total_amount,
                'coupon_code' => $invoice->coupon_code,
                'discount_amount' => $invoice->discount_amount,
                'pdf_path' => $invoice->pdf_path,
                'created_at' => $invoice->created_at->toDateTimeString(),
            ],
            'order_info' => [
                'number' => $order->number,
                'customer_name' => $order->first_name . ' ' . $order->last_name,
                'customer_email' => $order->email,
                'total' => $order->total
            ],
            'pdf_generated' => !empty($invoice->pdf_path),
            'generated_by' => Auth::user()->name,
            'generation_time' => now()->toDateTimeString()
        ];

        $description = $description ?? "Factura #{$invoice->id} generada para orden #{$order->number}";

        return $this->logAction(
            action: 'INVOICE_CREATED',
            model: $invoice,
            description: $description,
            oldValues: ['status' => 'pending_invoice'],
            newValues: $invoiceData
        );
    }


    /**
     * Método específico para eliminación de órdenes
     */
    public function logOrderDeletion($order, $description = null, $stockRestored = false)
    {
        Log::info('logOrderDeletion llamado', [
            'order_id' => $order->id,
            'order_number' => $order->number,
            'stock_restored' => $stockRestored
        ]);

        if (!$order) {
            Log::warning('logOrderDeletion llamado con orden nula');
            return null;
        }

        // Preparar datos de la orden antes de eliminar
        $orderData = [
            'order_info' => [
                'id' => $order->id,
                'number' => $order->number,
                'total' => $order->total,
                'status_id' => $order->status_id,
                'coupon_code' => $order->coupon_code,
                'discount_amount' => $order->discount_amount,
                'customer_id' => $order->user_id,
                'customer_name' => $order->first_name . ' ' . $order->last_name,
                'customer_email' => $order->email,
                'created_at' => $order->created_at->toDateTimeString(),
                'stock_devuelto' => $order->stock_devuelto
            ],
            'order_details' => $order->orderDetails->map(function($detail) {
                return [
                    'product_id' => $detail->product_id,
                    'product_name' => $detail->product->name ?? 'N/A',
                    'quantity' => $detail->quantity,
                    'unit_price' => $detail->unit_price,
                    'total_price' => $detail->total_price,
                ];
            })->toArray(),
            'invoice_info' => $order->invoice ? [
                'id' => $order->invoice->id,
                'total_amount' => $order->invoice->total_amount,
                'pdf_path' => $order->invoice->pdf_path
            ] : null
        ];

        $description = $description ?? "Orden #{$order->number} eliminada por " . Auth::user()->name;

        $newValues = [
            'status' => 'deleted',
            'deleted_by' => Auth::user()->name,
            'deleted_by_id' => Auth::id(),
            'deleted_at' => now()->toDateTimeString(),
            'deletion_ip' => Request::ip(),
            'stock_restored' => $stockRestored,
            'order_details_count' => count($orderData['order_details']),
            'total_order_value' => $order->total
        ];

        return $this->logAction(
            action: 'ORDER_DELETED',
            modelType: get_class($order),
            modelId: $order->id,
            description: $description,
            oldValues: $orderData,
            newValues: $newValues
        );
    }


    /**
     * Método específico para cambio de estado de órdenes
     */
    public function logOrderStatusChange($order, $oldStatus, $newStatus, $description = null, $stockRestored = false)
    {
        Log::info('logOrderStatusChange llamado', [
            'order_id' => $order->id,
            'order_number' => $order->number,
            'old_status' => $oldStatus->description ?? 'N/A',
            'new_status' => $newStatus->description,
            'stock_restored' => $stockRestored
        ]);

        $oldValues = [
            'status_id' => $order->getOriginal('status_id'),
            'status_description' => $oldStatus->description ?? 'N/A',
            'stock_devuelto' => $order->getOriginal('stock_devuelto')
        ];

        $newValues = [
            'status_id' => $newStatus->id,
            'status_description' => $newStatus->description,
            'stock_devuelto' => $order->stock_devuelto,
            'changed_by' => Auth::user()->name,
            'changed_by_id' => Auth::id(),
            'change_time' => now()->toDateTimeString(),
            'stock_restored' => $stockRestored,
            'is_cancelled' => $newStatus->description === 'Cancelled'
        ];

        $description = $description ?? "Estado de orden #{$order->number} cambiado de '{$oldValues['status_description']}' a '{$newStatus->description}'";

        return $this->logAction(
            action: 'ORDER_STATUS_CHANGED',
            model: $order,
            description: $description,
            oldValues: $oldValues,
            newValues: $newValues
        );
    }



    /**
     * Método específico para cancelación de órdenes
     */
    public function logOrderCancellation($order, $oldStatus, $stockRestored = false, $restoredItems = [], $description = null)
    {
        Log::info('logOrderCancellation llamado', [
            'order_id' => $order->id,
            'order_number' => $order->number,
            'old_status' => $oldStatus->description ?? 'N/A',
            'stock_restored' => $stockRestored
        ]);

        $cancellationData = [
            'cancellation_info' => [
                'cancelled_by' => Auth::user()->name,
                'cancelled_by_id' => Auth::id(),
                'cancellation_time' => now()->toDateTimeString(),
                'cancellation_ip' => Request::ip(),
                'old_status' => $oldStatus->description ?? 'N/A',
                'stock_restored' => $stockRestored,
                'restored_items_count' => count($restoredItems)
            ],
            'order_info' => [
                'number' => $order->number,
                'customer' => $order->first_name . ' ' . $order->last_name,
                'total' => $order->total,
                'items_count' => $order->orderDetails->count()
            ]
        ];

        if (!empty($restoredItems)) {
            $cancellationData['restored_items'] = $restoredItems;
        }

        $description = $description ?? "Orden #{$order->number} cancelada por " . Auth::user()->name;

        return $this->logAction(
            action: 'ORDER_CANCELLED',
            model: $order,
            description: $description,
            oldValues: [
                'status_id' => $order->getOriginal('status_id'),
                'status_description' => $oldStatus->description ?? 'N/A',
                'stock_devuelto' => $order->getOriginal('stock_devuelto')
            ],
            newValues: $cancellationData
        );
    }





    /**
     * Método específico para reemplazos de productos en órdenes
     */
    public function logProductReplacement($replacement, $order, $originalProduct, $replacementProduct, $description = null)
    {
        Log::info('logProductReplacement llamado', [
            'replacement_id' => $replacement->id,
            'order_id' => $order->id,
            'order_number' => $order->number,
            'original_product_id' => $originalProduct->id,
            'replacement_product_id' => $replacementProduct->id,
            'quantity' => $replacement->quantity
        ]);

        $replacementData = [
            'replacement_info' => [
                'id' => $replacement->id,
                'order_id' => $replacement->order_id,
                'quantity' => $replacement->quantity,
                'reason' => $replacement->reason,
                'created_at' => $replacement->created_at->toDateTimeString(),
            ],
            'original_product' => [
                'id' => $originalProduct->id,
                'name' => $originalProduct->name,
                'sku' => $originalProduct->sku ?? 'N/A',
                'current_stock' => $originalProduct->stock
            ],
            'replacement_product' => [
                'id' => $replacementProduct->id,
                'name' => $replacementProduct->name,
                'sku' => $replacementProduct->sku ?? 'N/A',
                'stock_before' => $replacementProduct->stock + $replacement->quantity, // Stock antes del reemplazo
                'stock_after' => $replacementProduct->stock
            ],
            'order_info' => [
                'number' => $order->number,
                'customer' => $order->first_name . ' ' . $order->last_name,
                'total' => $order->total
            ],
            'processed_by' => Auth::user()->name,
            'processed_by_id' => Auth::id(),
            'processing_time' => now()->toDateTimeString()
        ];

        $description = $description ?? "Producto '{$originalProduct->name}' reemplazado por '{$replacementProduct->name}' en orden #{$order->number}";

        return $this->logAction(
            action: 'PRODUCT_REPLACEMENT_CREATED',
            model: $replacement,
            description: $description,
            oldValues: [
                'status' => 'pending_replacement',
                'original_product_stock' => $originalProduct->stock,
                'replacement_product_stock' => $replacementProduct->stock + $replacement->quantity
            ],
            newValues: $replacementData
        );
    }



    /**
     * Método específico para errores en reemplazos de productos
     */
    public function logReplacementError($order, $originalProduct, $replacementProduct, $quantity, $reason, $errorMessage, $description = null)
    {
        Log::error('logReplacementError llamado', [
            'order_id' => $order->id,
            'original_product_id' => $originalProduct->id,
            'replacement_product_id' => $replacementProduct->id,
            'error' => $errorMessage
        ]);

        $description = $description ?? "Error en reemplazo de producto para orden #{$order->number}";

        return $this->logAction(
            action: 'PRODUCT_REPLACEMENT_FAILED',
            description: $description,
            oldValues: [
                'attempted_replacement' => [
                    'order_id' => $order->id,
                    'order_number' => $order->number,
                    'original_product' => [
                        'id' => $originalProduct->id,
                        'name' => $originalProduct->name,
                        'current_stock' => $originalProduct->stock
                    ],
                    'replacement_product' => [
                        'id' => $replacementProduct->id,
                        'name' => $replacementProduct->name,
                        'current_stock' => $replacementProduct->stock
                    ],
                    'quantity' => $quantity,
                    'reason' => $reason
                ],
                'error' => $errorMessage
            ],
            newValues: [
                'status' => 'replacement_failed',
                'error_time' => now()->toDateTimeString(),
                'attempted_by' => Auth::user()->name
            ]
        );
    }



    /**
     * Método específico para hitos de órdenes
     */
    public function logOrderMilestone($milestone, $totalOrders, $order, $description = null)
    {
        Log::info('logOrderMilestone llamado', [
            'milestone' => $milestone,
            'total_orders' => $totalOrders,
            'order_id' => $order->id,
            'order_number' => $order->number
        ]);

        $milestoneData = [
            'milestone_info' => [
                'milestone_number' => $milestone,
                'total_orders' => $totalOrders,
                'achievement_percentage' => ($milestone / 10000) * 100, // Para hitos hasta 10,000
                'is_major_milestone' => in_array($milestone, [1000, 5000, 10000])
            ],
            'triggering_order' => [
                'id' => $order->id,
                'number' => $order->number,
                'customer' => $order->first_name . ' ' . $order->last_name,
                'total' => $order->total,
                'created_at' => $order->created_at->toDateTimeString()
            ],
            'milestone_type' => $this->getMilestoneType($milestone),
            'achieved_at' => now()->toDateTimeString(),
            'system_generated' => true
        ];

        $description = $description ?? "¡Hito alcanzado! {$milestone} órdenes procesadas - Orden #{$order->number}";

        return $this->logAction(
            action: 'ORDER_MILESTONE_ACHIEVED',
            model: $order,
            description: $description,
            oldValues: [
                'previous_total_orders' => $totalOrders - 1,
                'previous_milestone' => $this->getPreviousMilestone($milestone),
                'status' => 'approaching_milestone'
            ],
            newValues: $milestoneData
        );
    }

    /**
     * Método específico para creación de notificaciones de hitos
     */
    public function logMilestoneNotification($milestoneNotification, $milestone, $totalOrders, $order, $description = null)
    {
        Log::info('logMilestoneNotification llamado', [
            'notification_id' => $milestoneNotification->id,
            'milestone' => $milestone,
            'total_orders' => $totalOrders
        ]);

        $notificationData = [
            'notification_info' => [
                'id' => $milestoneNotification->id,
                'milestone' => $milestoneNotification->milestone,
                'total_orders' => $milestoneNotification->total_orders,
                'order_id' => $milestoneNotification->order_id,
                'shown' => $milestoneNotification->shown,
                'created_at' => $milestoneNotification->created_at->toDateTimeString()
            ],
            'milestone_context' => [
                'milestone_type' => $this->getMilestoneType($milestone),
                'significance' => $this->getMilestoneSignificance($milestone),
                'next_milestone' => $this->getNextMilestone($milestone)
            ],
            'system_metrics' => [
                'orders_per_day' => $this->calculateOrdersPerDay(),
                'days_to_next_milestone' => $this->calculateDaysToNextMilestone($totalOrders, $milestone)
            ]
        ];

        $description = $description ?? "Notificación de hito #{$milestone} creada para orden #{$order->number}";

        return $this->logAction(
            action: 'MILESTONE_NOTIFICATION_CREATED',
            model: $milestoneNotification,
            description: $description,
            oldValues: [
                'milestone_state' => 'pending_notification',
                'notification_exists' => false
            ],
            newValues: $notificationData
        );
    }

    /**
     * Método específico para eliminación de notificaciones de hitos
     */
    public function logMilestoneNotificationDeletion($order, $deletedCount, $description = null)
    {
        Log::info('logMilestoneNotificationDeletion llamado', [
            'order_id' => $order->id,
            'deleted_notifications_count' => $deletedCount
        ]);

        $description = $description ?? "Notificaciones de hito eliminadas por orden #{$order->number}";

        return $this->logAction(
            action: 'MILESTONE_NOTIFICATIONS_DELETED',
            modelType: get_class($order),
            modelId: $order->id,
            description: $description,
            oldValues: [
                'order_info' => [
                    'id' => $order->id,
                    'number' => $order->number
                ],
                'notifications_associated' => $deletedCount
            ],
            newValues: [
                'deleted_count' => $deletedCount,
                'deletion_reason' => 'order_deleted',
                'deleted_by_system' => true,
                'deletion_time' => now()->toDateTimeString()
            ]
        );
    }

    /**
     * Métodos auxiliares para hitos
     */
    private function getMilestoneType($milestone)
    {
        if ($milestone >= 10000) return 'major_achievement';
        if ($milestone >= 5000) return 'significant_milestone';
        if ($milestone >= 1000) return 'milestone';
        return 'minor_milestone';
    }

    private function getMilestoneSignificance($milestone)
    {
        $significance = [
            692 => 'initial_target',
            693 => 'initial_target',
            694 => 'initial_target',
            695 => 'initial_target',
            1000 => 'first_major_milestone',
            2000 => 'growth_milestone',
            5000 => 'significant_achievement',
            10000 => 'major_landmark'
        ];

        return $significance[$milestone] ?? 'standard_milestone';
    }

    private function getPreviousMilestone($currentMilestone)
    {
        $milestones = [692,693,694,695, 1000, 2000, 5000, 10000];
        $index = array_search($currentMilestone, $milestones);
        return $index > 0 ? $milestones[$index - 1] : null;
    }

    private function getNextMilestone($currentMilestone)
    {
        $milestones = [692,693,694,695, 1000, 2000, 5000, 10000];
        $index = array_search($currentMilestone, $milestones);
        return isset($milestones[$index + 1]) ? $milestones[$index + 1] : null;
    }

    private function calculateOrdersPerDay()
    {
        // Calcular promedio de órdenes por día (últimos 30 días)
        $thirtyDaysAgo = now()->subDays(30);
        $recentOrders = \App\Models\Order::where('created_at', '>=', $thirtyDaysAgo)->count();

        return $recentOrders > 0 ? round($recentOrders / 30, 2) : 0;
    }

    private function calculateDaysToNextMilestone($currentTotal, $currentMilestone)
    {
        $nextMilestone = $this->getNextMilestone($currentMilestone);
        if (!$nextMilestone) return null;

        $ordersPerDay = $this->calculateOrdersPerDay();
        if ($ordersPerDay <= 0) return null;

        $ordersNeeded = $nextMilestone - $currentTotal;
        return ceil($ordersNeeded / $ordersPerDay);
    }


}
