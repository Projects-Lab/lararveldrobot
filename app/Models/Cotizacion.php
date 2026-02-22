<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    use HasFactory;


    protected $table = 'cotizaciones';
    
    protected $fillable = [
        'numero',
        'cliente_id',
        'fecha',
        'estado',
        'subtotal',
        'total',
        'notas',
        'created_by',
    ];

    protected $casts = [
        'fecha' => 'date',
        'subtotal' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function items()
    {
        return $this->hasMany(CotizacionItem::class);
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}