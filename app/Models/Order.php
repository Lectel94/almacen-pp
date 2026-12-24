<?php

namespace App\Models;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

use App\Traits\Auditable;

class Order extends Model
{
    /* use Auditable;

    protected $auditInclude = [
        'number',
        'first_name',
        'user_id',
        'last_name',
        'company_name',
        'address',
        'city',
        'country',
        'postcode',
        'mobile',
        'email',
        'notes',
        'total',
        'status_id',
        'stock_devuelto',
        'coupon_code',
        'discount_amount'
    ]; */



    protected $fillable = [
        'number','first_name', 'user_id','last_name', 'company_name', 'address', 'city',
        'country', 'postcode', 'mobile', 'email', 'notes', 'total', 'status_id','stock_devuelto','coupon_code','discount_amount'
    ];



    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function productReplacements()
    {
        return $this->hasMany(ProductReplacements::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function verificarMonto()
    {
        $sumaDetalles = $this->orderDetails()->sum('total_price');
        return $this->total == $sumaDetalles;
    }

    public function verificarMontoDetalles()
    {
        $sumaDetalles = $this->orderDetails()->sum('total_price');
        $diferencia = $this->total - $sumaDetalles;

        return [
            'coincide' => $diferencia == 0,
            'diferencia' => $diferencia,
            'totalOrden' => $this->total,
            'sumaDetalles' => $sumaDetalles,
        ];
    }

    public function PDFGenerate(){
        $invoice = $this->invoice;
        $pdf = Pdf::loadView('Invoice.pdf', compact('invoice'));
        $pdfPath = 'invoices/invo_'.$this->number.'.pdf';
        Storage::put($pdfPath, $pdf->output());

        $invoice->pdf_path = $pdfPath;
        $invoice->mail_send = false;
        $invoice->save();
    }




    // Auditoria de inconsistencias En el modelo Order.php
    public function verifyStockMovements()
    {
        $inconsistencies = [];
        $details = $this->orderDetails()->with('product')->get();

        foreach ($details as $detail) {
            $product = $detail->product;

            // Buscar movimiento de stock para este producto y orden
            $movement = $product->stockMovements()
                ->where('movement_type', 'salida')
                ->where('quantity', $detail->quantity)
                ->where('description', 'like', '%Orden:' . $this->number . '%')
                ->first();

            if (!$movement) {
                $inconsistencies[] = [
                    'type' => 'missing_stock_movement',
                    'order_detail_id' => $detail->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $detail->quantity,
                    'expected_description' => 'Orden: ' . $this->number
                ];
            } else {
                // Verificar que los valores coinciden
                if ($movement->quantity != $detail->quantity) {
                    $inconsistencies[] = [
                        'type' => 'quantity_mismatch',
                        'order_detail_id' => $detail->id,
                        'movement_id' => $movement->id,
                        'product_id' => $product->id,
                        'order_quantity' => $detail->quantity,
                        'movement_quantity' => $movement->quantity
                    ];
                }
            }
        }

        return [
            'order_id' => $this->id,
            'order_number' => $this->number,
            'valid' => empty($inconsistencies),
            'total_details' => $details->count(),
            'inconsistencies' => $inconsistencies,
            'inconsistency_count' => count($inconsistencies)
        ];
    }

    /**
     * Vendedor asignado al cliente de esta orden.
     * Devuelve null si el cliente no tiene vendedor.
     */
    public function getVendedorAttribute()
    {
        return $this->user?->vendedor;
    }

    /**
     * Información lista para mostrar/PDF del vendedor asignado.
     */
    public function getVendedorInfoAttribute(): array
    {
        $v = $this->vendedor;
        if (!$v) {
            return [];
        }

        return [
            'id' => $v->id,
            'name' => $v->name,
            'email' => $v->email,
            'phone' => $v->phone,
            'business_name' => $v->business_name,
            'address' => $v->address,
            'city' => $v->city,
            'state' => $v->state,
            'zip_code' => $v->zip_code,
        ];
    }
}
