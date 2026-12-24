<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reviews extends Model
{
    use HasFactory;
    use Auditable;

    protected $auditInclude = [
        'product_id',
        'user_id',
        'rating',
        'title',
        'content',
        'status'
    ];

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'product_id',
        'user_id',
        'rating',
        'title',
        'content',
        'status',
    ];

    // Opcional: si usas soft deletes
    // use \Illuminate\Database\Eloquent\SoftDeletes;
    // protected $dates = ['deleted_at'];

    /**
     * Relaciones
     */

    // Revisión pertenece a un producto
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Revisión pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accesorios (opcional)
     * - Formatear el rating para siempre mostrar números enteros
     */
    protected $appends = [
        // si necesitas propiedades calculadas, añádelas aquí
    ];

    // Ejemplo de accesor para obtener un rating como estrella (opcional)
    public function getRatingStarsAttribute()
    {
        return str_repeat('★', (int) $this->rating) .
               str_repeat('☆', 5 - (int) $this->rating);
    }

    /**
     * Scopes (opcional) - filtros comunes
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
