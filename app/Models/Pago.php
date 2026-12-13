<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $table = 'pagos';

    protected $fillable = ['cc', 'pago_mensual', 'fecha_pago', 'ip_cliente'];

    protected $casts = ['fecha_pago' => 'date'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cc', 'cc');
    }
}