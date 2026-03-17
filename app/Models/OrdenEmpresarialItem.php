<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenEmpresarialItem extends Model
{
    protected $table = 'orden_empresarial_items';

    protected $fillable = [
        'orden_id',
        'producto_variante_id',
        'nombre_producto',
        'cantidad',
        'precio_unitario',
        'subtotal',
    ];

    public function orden()
    {
        return $this->belongsTo(OrdenEmpresarial::class, 'orden_id');
    }

    public function variante()
    {
        return $this->belongsTo(ProductoVariante::class, 'producto_variante_id');
    }
}
