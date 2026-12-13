<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $primaryKey = 'cc';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['cc', 'correo', 'nombres', 'direccion', 'telefono'];

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'cc', 'cc');
    }
}