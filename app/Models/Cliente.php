<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Cliente extends Authenticatable
{
    protected $table = 'clientes';

    /** Condiciones frente al IVA para "Mis datos" y el admin */
    public const CONDICIONES_IVA = ['Responsable inscripto', 'Monotributista', 'Exento', 'Consumidor final'];

    protected $fillable = [
        'usuario', 'password', 'nombre', 'email', 'cuil', 'cuit', 'condicion_iva',
        'telefono', 'contacto_nombre', 'domicilio', 'localidad', 'provincia', 'codigo_postal', 'activo',
        'descuento', 'descuento1', 'descuento2', 'descuento3',
        'cuenta_aprobada_notificada_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'activo' => 'boolean',
        'descuento' => 'decimal:2',
        'descuento1' => 'decimal:2',
        'descuento2' => 'decimal:2',
        'descuento3' => 'decimal:2',
        'cuenta_aprobada_notificada_at' => 'datetime',
    ];

    public function carrito()
    {
        return $this->hasMany(Carrito::class);
    }

    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }

    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class);
    }

    public function categoriaDescuentos()
    {
        return $this->hasMany(ClienteCategoriaDescuento::class);
    }

    /**
     * Multiplica una lista de descuentos en cascada y devuelve el factor de precio.
     * Ej: cascada(30, 10, 5) => 0.70 * 0.90 * 0.95 = 0.5985
     */
    public static function cascada(...$descuentos): float
    {
        $factor = 1.0;
        foreach ($descuentos as $d) {
            $factor *= 1 - ((float) $d) / 100;
        }
        return $factor;
    }

    /**
     * Factor de precio final para un producto: descuentos generales del cliente
     * (cascada) y, si existe, los descuentos de la categoría encima (también en cascada).
     */
    public function multiplicadorDescuento(?int $categoriaId = null): float
    {
        $factor = self::cascada($this->descuento1, $this->descuento2, $this->descuento3);

        if ($categoriaId) {
            $cat = $this->categoriaDescuentos->firstWhere('product_category_id', $categoriaId);
            if ($cat) {
                $factor *= self::cascada($cat->descuento1, $cat->descuento2, $cat->descuento3);
            }
        }

        return $factor;
    }

    /** Descuento efectivo combinado en % (lo que se muestra al cliente). */
    public function porcentajeDescuento(?int $categoriaId = null): float
    {
        return round((1 - $this->multiplicadorDescuento($categoriaId)) * 100, 2);
    }

    /** Descuentos en cascada como texto, ej. "10%+5%+2%" (generales y luego los de la categoría) */
    public function etiquetaDescuento(?int $categoriaId = null): string
    {
        $lista = [$this->descuento1, $this->descuento2, $this->descuento3];

        if ($categoriaId && ($cat = $this->categoriaDescuentos->firstWhere('product_category_id', $categoriaId))) {
            array_push($lista, $cat->descuento1, $cat->descuento2, $cat->descuento3);
        }

        return collect($lista)
            ->filter(fn ($d) => (float) $d > 0)
            ->map(fn ($d) => rtrim(rtrim(number_format((float) $d, 2, ',', ''), '0'), ',') . '%')
            ->implode('+');
    }

    /** Precio con todos los descuentos aplicados. */
    public function precioConDescuento(float $precio, ?int $categoriaId = null): float
    {
        return $precio * $this->multiplicadorDescuento($categoriaId);
    }
}
