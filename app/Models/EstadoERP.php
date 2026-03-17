<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoERP extends Model
{
    protected $table = 'estado_erp';

    protected $fillable = ['nivel'];

    private const NIVELES = ['Básico', 'Integrado', 'Automatizado', 'Optimizado'];

    /** Obtiene (o crea) el único registro global de estado ERP. */
    public static function obtener(): self
    {
        return self::firstOrCreate([], ['nivel' => 'Básico']);
    }

    /** Lista de niveles disponibles. */
    public static function niveles(): array
    {
        return self::NIVELES;
    }

    /** Índice del nivel actual (0–3). */
    public function indice(): int
    {
        return array_search($this->nivel, self::NIVELES) ?: 0;
    }

    /** Porcentaje de progreso (25 / 50 / 75 / 100). */
    public function porcentaje(): int
    {
        return ($this->indice() + 1) * 25;
    }

    /** Color Bootstrap según nivel. */
    public function color(): string
    {
        return match ($this->nivel) {
            'Básico'       => 'danger',
            'Integrado'    => 'warning',
            'Automatizado' => 'info',
            'Optimizado'   => 'success',
            default        => 'secondary',
        };
    }

    /** Descripción larga del nivel. */
    public function descripcion(): string
    {
        return match ($this->nivel) {
            'Básico'       => 'Operaciones fundamentales activas. Procesos manuales dominantes. Sin integración entre módulos.',
            'Integrado'    => 'CRM, SCM y ERP conectados. Los datos fluyen entre módulos sin duplicación de información.',
            'Automatizado' => 'Las ventas desencadenan actualizaciones automáticas de inventario, pedidos e historial.',
            'Optimizado'   => 'Sistema maduro con KPIs, gráficas en tiempo real y toma de decisiones basada en datos.',
            default        => '',
        };
    }

    /** Checklist de avance: lista de hitos y si están cumplidos. */
    public function checklist(): array
    {
        $idx = $this->indice();

        return [
            ['label' => 'Módulo CRM funcional (clientes e interacciones)',   'done' => $idx >= 0],
            ['label' => 'Módulo SCM con inventario y proveedores',            'done' => $idx >= 0],
            ['label' => 'Órdenes empresariales operativas',                   'done' => $idx >= 1],
            ['label' => 'Integración CRM + SCM + ERP sin duplicación',        'done' => $idx >= 1],
            ['label' => 'Automatización: venta → inventario → historial',     'done' => $idx >= 2],
            ['label' => 'Roles empresariales (ventas / logística)',            'done' => $idx >= 2],
            ['label' => 'Dashboard ERP con KPIs y gráficas',                  'done' => $idx >= 3],
            ['label' => 'Reportes avanzados y exportación de datos',          'done' => $idx >= 3],
        ];
    }
}
