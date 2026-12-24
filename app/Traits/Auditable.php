<?php
// app/Traits/Auditable.php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait Auditable
{
    // Cambiar el nombre de las propiedades para evitar conflictos
    protected $auditableExclude = [
        'created_at',
        'updated_at',
        'remember_token',
    ];

    protected $auditableInclude = [];

    public static function bootAuditable()
    {
        static::created(function (Model $model) {
            self::audit('created', $model);
        });

        static::updated(function (Model $model) {
            self::audit('updated', $model);
        });

        static::deleted(function (Model $model) {
            self::audit('deleted', $model);
        });
    }

    protected static function audit($action, Model $model)
    {
        // Verificar si se debe auditar según el rol del usuario
        if (!self::shouldAudit()) {
            return;
        }

        // El resto del código permanece igual...
        $auditableFields = self::getAuditableFields($model);

        switch ($action) {
            case 'created':
                $oldValues = null;
                $newValues = self::getFilteredAttributes($model->getAttributes(), $auditableFields);
                $changedFields = array_keys($newValues);
                break;

            case 'updated':
                $changes = self::getChangedAttributes($model, $auditableFields);
                $oldValues = $changes['old'] ?? null;
                $newValues = $changes['new'] ?? null;
                $changedFields = $changes['fields'] ?? [];
                break;

            case 'deleted':
                $oldValues = self::getFilteredAttributes($model->getAttributes(), $auditableFields);
                $newValues = null;
                $changedFields = array_keys($oldValues);
                break;

            default:
                return;
        }

        // Resto del código original...
        if ($action === 'updated' && empty($changedFields)) {
            return;
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'description' => self::getAuditDescription($action, $model, $changedFields),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'url' => Request::fullUrl(),
        ]);
    }

    /**
     * Obtiene la lista de campos auditable
     */
    protected static function getAuditableFields(Model $model)
    {
        // Usar los nuevos nombres de propiedades
        $auditInclude = property_exists($model, 'auditableInclude') ? $model->auditableInclude : [];
        $auditExclude = property_exists($model, 'auditableExclude') ? $model->auditableExclude : [];

        // Si hay campos específicos para incluir, usar esos
        if (!empty($auditInclude)) {
            return $auditInclude;
        }

        // Si no, excluir los campos no deseados
        $allFields = array_keys($model->getAttributes());
        $excludeFields = array_merge(
            $auditExclude,
            ['created_at', 'updated_at', 'remember_token']
        );

        return array_diff($allFields, $excludeFields);
    }

    /**
     * Obtiene solo los atributos que cambiaron (para updates)
     */
    protected static function getChangedAttributes(Model $model, array $auditableFields)
    {
        $oldValues = [];
        $newValues = [];
        $changedFields = [];

        foreach ($model->getDirty() as $attribute => $newValue) {
            // Solo auditar campos en la lista de auditable
            if (!in_array($attribute, $auditableFields)) {
                continue;
            }

            $oldValues[$attribute] = $model->getOriginal($attribute);
            $newValues[$attribute] = $newValue;
            $changedFields[] = $attribute;
        }

        return [
            'old' => !empty($oldValues) ? $oldValues : null,
            'new' => !empty($newValues) ? $newValues : null,
            'fields' => $changedFields,
        ];
    }

    /**
     * Filtra atributos según campos auditable
     */
    protected static function getFilteredAttributes(array $attributes, array $auditableFields)
    {
        return array_intersect_key($attributes, array_flip($auditableFields));
    }

    /**
     * Genera una descripción más específica con los campos cambiados
     */
    protected static function getAuditDescription($action, Model $model, array $changedFields = [])
    {
        $modelName = class_basename($model);
        $modelId = $model->getKey();

        switch ($action) {
            case 'created':
                return "Se creó {$modelName} #{$modelId}";

            case 'updated':
                if (empty($changedFields)) {
                    return "Se actualizó {$modelName} #{$modelId} (sin cambios visibles)";
                }

                $fieldNames = self::getFieldDisplayNames($changedFields);
                $fieldsText = implode(', ', $fieldNames);

                if (count($changedFields) === 1) {
                    return "Se actualizó el campo {$fieldsText} en {$modelName} #{$modelId}";
                }

                return "Se actualizaron los campos {$fieldsText} en {$modelName} #{$modelId}";

            case 'deleted':
                return "Se eliminó {$modelName} #{$modelId}";

            default:
                return "Acción {$action} en {$modelName} #{$modelId}";
        }
    }

    /**
     * Convierte nombres de campos a formato legible - AHORA PÚBLICO
     */
    public static function getFieldDisplayNames(array $fields)
    {
        $displayNames = [
            // Campos comunes de productos
            'name' => 'nombre',
            'description' => 'descripción',
            'image_url' => 'imagen',
            'sku' => 'SKU',
            'barcode' => 'código de barras',
            'stock' => 'stock',
            'min_stock' => 'stock mínimo',
            'list_price' => 'precio de lista',
            'cost_unit' => 'costo unitario',
            'total_value' => 'valor total',
            'potencial_revenue' => 'ingreso potencial',
            'potencial_profit' => 'ganancia potencial',
            'profit_margin' => 'margen de ganancia',
            'markup' => 'markup',
            'warehouse_id' => 'almacén',
            'category_id' => 'categoría',
            'variant_id' => 'variante',
            'vendor_id' => 'proveedor',
            'active' => 'activo',

            // Campos de usuarios
            'email' => 'email',
            'business_name' => 'nombre de empresa',
            'address' => 'dirección',
            'phone' => 'teléfono',
            'city' => 'ciudad',
            'state' => 'estado',
            'zip_code' => 'código postal',
            'business_type' => 'tipo de negocio',
            'tax_id_no' => 'NIT/RFC',
            'receiving_hours' => 'horario de recepción',
            'chain_stores' => 'tiendas cadena',
            'zone' => 'zona',

            // Campos de órdenes
            'number' => 'número de orden',
            'first_name' => 'nombre',
            'last_name' => 'apellido',
            'company_name' => 'nombre de compañía',
            'country' => 'país',
            'postcode' => 'código postal',
            'mobile' => 'móvil',
            'notes' => 'notas',
            'total' => 'total',
            'status_id' => 'estado',
            'stock_devuelto' => 'stock devuelto',
            'coupon_code' => 'código de cupón',
            'discount_amount' => 'monto de descuento',

            // Campos de cupones
            'code' => 'código',
            'discount_amount' => 'monto de descuento',
            'is_percentage' => 'es porcentaje',
            'expires_at' => 'fecha de expiración',
            'min_purchase' => 'compra mínima',
            'max_uses' => 'usos máximos',
            'current_uses' => 'usos actuales',
            'user_limit' => 'límite por usuario',
            'is_active' => 'activo',
            'applicable_to' => 'aplicable a',
            'type' => 'tipo',

            // Campos de facturas
            'issued_date' => 'fecha de emisión',
            'total_amount' => 'monto total',
            'paid' => 'pagado',
            'payment_method' => 'método de pago',
            'mail_send' => 'correo enviado',

            // Campos de reseñas y testimonios
            'rating' => 'calificación',
            'title' => 'título',
            'content' => 'contenido',
            'status' => 'estado',

            // Campos de reemplazos de productos
            'original_product_id' => 'producto original',
            'replacement_product_id' => 'producto de reemplazo',
            'quantity' => 'cantidad',
            'reason' => 'razón',

            // Campos de movimientos de stock
            'movement_type' => 'tipo de movimiento',
            'stock_actual' => 'stock actual',
            'stock_despues' => 'stock después',
        ];

        return array_map(function ($field) use ($displayNames) {
            return $displayNames[$field] ?? $field;
        }, $fields);
    }


    /**
     * Método para registrar acciones personalizadas
     */
    public function logCustomAction($action, $description, $extraData = null)
    {
        if (!self::shouldAudit()) {
            return;
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => get_class($this),
            'model_id' => $this->getKey(),
            'old_values' => null,
            'new_values' => $extraData,
            'description' => $description,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'url' => Request::fullUrl(),
        ]);
    }

    /**
     * Método para registrar cambios específicos manualmente
     */
    public function logSpecificChange($field, $oldValue, $newValue, $description = null)
    {
        if (!self::shouldAudit()) {
            return;
        }

        $description = $description ?? "Cambio en {$field} de '{$oldValue}' a '{$newValue}'";

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => get_class($this),
            'model_id' => $this->getKey(),
            'old_values' => [$field => $oldValue],
            'new_values' => [$field => $newValue],
            'description' => $description,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'url' => Request::fullUrl(),
        ]);
    }

    // Agrega este método al trait Auditable.php
    protected static function shouldAudit()
    {
        $user = Auth::user();

        // Si no hay usuario autenticado, no auditar
        if (!$user) {
            return false;
        }

        // Lista de roles permitidos para auditoría
        $allowedRoles = ['Admin', 'Almacen', 'Vendedor'];

        // Verificar si el usuario tiene alguno de los roles permitidos
        return $user->hasAnyRole($allowedRoles);
    }
}
