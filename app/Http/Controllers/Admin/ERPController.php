<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EstadoERP;
use App\Models\MateriaPrima;
use App\Models\OrdenEmpresarial;
use App\Models\OrdenEmpresarialItem;
use App\Models\Pedido;
use App\Models\ProductoVariante;
use App\Models\Reabastecimiento;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ERPController extends Controller
{
    /* ════════════════════════════════════════════════════════
     *  3.4  DASHBOARD ERP
     *  GET  /admin/erp
     * ════════════════════════════════════════════════════════ */
    public function dashboard()
    {
        // Estados que cuentan como "procesadas" (completado O procesando)
        $estadosActivos = ['completado', 'procesando'];

        // ── KPIs principales ──────────────────────────────
        $ventasTotales      = OrdenEmpresarial::whereIn('estado', $estadosActivos)->sum('total');
        $ordenesProcesadas  = OrdenEmpresarial::whereIn('estado', $estadosActivos)->count();
        $totalOrdenes       = OrdenEmpresarial::count();
        $ordenesPendientes  = OrdenEmpresarial::where('estado', 'pendiente')->count();
        $clientesActivos    = User::role('cliente')->count();
        $productosVendidos  = (int) DB::table('pedido_items')->sum('cantidad');

        // ── Inventario (SCM integrado) ─────────────────────
        $inventarioTotal    = MateriaPrima::where('activo', true)->sum('cantidad_actual');
        $inventarioCritico  = MateriaPrima::whereRaw('cantidad_actual <= minimo')->where('activo', true)->count();

        // ── Gráfica de ventas (últimos 7 días) ────────────
        $diasRaw = collect(range(6, 0))->map(fn($i) => now()->subDays($i)->toDateString());

        $ventasPorDia = DB::table('ordenes_empresariales')
            ->whereIn('estado', $estadosActivos)
            ->where('created_at', '>=', now()->subDays(6)->format('Y-m-d') . ' 00:00:00')
            ->selectRaw('DATE(created_at) as fecha, SUM(total) as total, COUNT(*) as num_ordenes')
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy(fn($row) => (string) $row->fecha);

        $labelsChart  = $diasRaw->map(fn($d) => \Carbon\Carbon::parse($d)->isoFormat('D MMM'))->values();
        $ventasChart  = $diasRaw->map(fn($d) => round((float)($ventasPorDia[(string)$d]->total ?? 0), 2))->values();
        $ordenesChart = $diasRaw->map(fn($d) => (int)($ventasPorDia[(string)$d]->num_ordenes ?? 0))->values();

        // ── Top 5 clientes ─────────────────────────────────
        $topClientes = OrdenEmpresarial::select(
            'cliente_id',
            DB::raw('COUNT(*) as total_ordenes'),
            DB::raw('SUM(total) as total_ventas')
        )
            ->whereIn('estado', $estadosActivos)
            ->groupBy('cliente_id')
            ->orderByDesc('total_ventas')
            ->limit(5)
            ->with('cliente')
            ->get();

        // ── Estado ERP actual ──────────────────────────────
        $estadoERP = EstadoERP::obtener();

        // ── Órdenes recientes ──────────────────────────────
        $ultimasOrdenes = OrdenEmpresarial::with('cliente')
            ->latest()
            ->limit(5)
            ->get();

        return view('administrador.erp.dashboard', compact(
            'ventasTotales', 'ordenesProcesadas', 'totalOrdenes', 'ordenesPendientes',
            'clientesActivos', 'productosVendidos', 'inventarioTotal', 'inventarioCritico',
            'labelsChart', 'ventasChart', 'ordenesChart',
            'topClientes', 'estadoERP', 'ultimasOrdenes'
        ));
    }

    /* ════════════════════════════════════════════════════════
     *  3.4  MÉTRICAS JSON
     *  GET  /admin/erp/metricas
     * ════════════════════════════════════════════════════════ */
    public function metricas()
    {
        return response()->json([
            'ventas_totales'        => OrdenEmpresarial::where('estado', 'completado')->sum('total'),
            'ordenes_procesadas'    => OrdenEmpresarial::where('estado', 'completado')->count(),
            'productos_vendidos'    => (int) DB::table('pedido_items')->sum('cantidad'),
            'clientes_activos'      => User::role('cliente')->count(),
            'inventario_disponible' => MateriaPrima::where('activo', true)->sum('cantidad_actual'),
            'inventario_critico'    => MateriaPrima::whereRaw('cantidad_actual <= minimo')->where('activo', true)->count(),
        ]);
    }

    /* ════════════════════════════════════════════════════════
     *  3.1  LISTAR ÓRDENES EMPRESARIALES
     *  GET  /admin/erp/ordenes
     * ════════════════════════════════════════════════════════ */
    public function index(Request $request)
    {
        $query = OrdenEmpresarial::with(['cliente', 'usuario'])->latest();

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('buscar')) {
            $b = $request->buscar;
            $query->whereHas('cliente', fn($q) =>
                $q->where('name', 'like', "%$b%")->orWhere('email', 'like', "%$b%")
            );
        }

        $ordenes = $query->paginate(15)->withQueryString();

        // Totales para los tabs
        $totalesPorEstado = OrdenEmpresarial::select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->pluck('total', 'estado');

        return view('administrador.erp.ordenes.index', compact('ordenes', 'totalesPorEstado'));
    }

    /* ════════════════════════════════════════════════════════
     *  3.1  FORMULARIO CREAR ORDEN
     *  GET  /admin/erp/ordenes/create
     * ════════════════════════════════════════════════════════ */
    public function create()
    {
        $clientes  = User::role('cliente')->orderBy('name')->get();
        $variantes = ProductoVariante::with('producto')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        // Preparar array simple para JS (evita problemas de Blade con fn() en @json)
        $variantesJs = $variantes->map(function ($v) {
            return [
                'id'     => $v->id,
                'label'  => ($v->producto->nombre ?? 'Producto') . ' – ' . $v->nombre,
                'precio' => $v->precio,
            ];
        })->values()->toArray();

        return view('administrador.erp.ordenes.create', compact('clientes', 'variantes', 'variantesJs'));
    }

    /* ════════════════════════════════════════════════════════
     *  3.1  GUARDAR ORDEN
     *  POST /admin/erp/ordenes
     * ════════════════════════════════════════════════════════ */
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id'               => 'required|exists:users,id',
            'notas'                    => 'nullable|string|max:500',
            'items'                    => 'required|array|min:1',
            'items.*.variante_id'      => 'required|exists:producto_variantes,id',
            'items.*.cantidad'         => 'required|integer|min:1',
            'items.*.precio_unitario'  => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $orden = OrdenEmpresarial::create([
                'cliente_id'  => $request->cliente_id,
                'usuario_id'  => Auth::id(),
                'fecha'       => now(),
                'estado'      => 'pendiente',
                'total'       => 0,
                'notas'       => $request->notas,
            ]);

            foreach ($request->items as $item) {
                $variante = ProductoVariante::findOrFail($item['variante_id']);
                $subtotal = $item['cantidad'] * $item['precio_unitario'];

                OrdenEmpresarialItem::create([
                    'orden_id'             => $orden->id,
                    'producto_variante_id' => $variante->id,
                    'nombre_producto'      => $variante->nombre,
                    'cantidad'             => $item['cantidad'],
                    'precio_unitario'      => $item['precio_unitario'],
                    'subtotal'             => $subtotal,
                ]);
            }

            $orden->recalcularTotal();
        });

        return redirect()->route('admin.erp.ordenes.index')
            ->with('success', '✅ Orden empresarial creada correctamente.');
    }

    /* ════════════════════════════════════════════════════════
     *  3.1  DETALLE DE ORDEN
     *  GET  /admin/erp/ordenes/{orden}
     * ════════════════════════════════════════════════════════ */
    public function show(OrdenEmpresarial $orden)
    {
        $orden->load(['cliente', 'usuario', 'items.variante.producto']);
        return view('administrador.erp.ordenes.show', compact('orden'));
    }

    /* ════════════════════════════════════════════════════════
     *  3.1  ACTUALIZAR ESTADO
     *  PUT  /admin/erp/ordenes/{orden}/estado
     * ════════════════════════════════════════════════════════ */
    public function updateEstado(Request $request, OrdenEmpresarial $orden)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,procesando,completado,cancelado',
        ]);

        $orden->update(['estado' => $request->estado]);

        return back()->with('success', "Estado actualizado a «{$request->estado}».");
    }

    /* ════════════════════════════════════════════════════════
     *  3.2  PROCESAR ORDEN (AUTOMATIZACIÓN COMPLETA)
     *  POST /admin/erp/ordenes/{orden}/procesar
     *
     *  Flujo: Crear Orden → Reducir stock → Registrar movimiento → Guardar historial
     * ════════════════════════════════════════════════════════ */
    public function procesar(OrdenEmpresarial $orden)
    {
        if ($orden->estado === 'completado') {
            return back()->with('error', 'Esta orden ya fue procesada anteriormente.');
        }

        if ($orden->estado === 'cancelado') {
            return back()->with('error', 'No se puede procesar una orden cancelada.');
        }

        DB::transaction(function () use ($orden) {

            // 1️⃣  Marcar como procesando
            $orden->update(['estado' => 'procesando']);

            // 2️⃣  Generar Pedido en el sistema de ventas (integración ERP ↔ CRM)
            $pedido = Pedido::create([
                'user_id'        => $orden->cliente_id,
                'telefono'       => '-',
                'direccion'      => 'ERP',
                'total'          => $orden->total,
                'estado'         => 'completado',
                'metodo_pago'    => 'erp',
                'notas_internas' => 'Generado automáticamente · Orden ERP #' . $orden->id,
                'completado_en'  => now(),
            ]);

            // 3️⃣  Registrar items del pedido (trazabilidad en pedido_items)
            foreach ($orden->items as $item) {
                DB::table('pedido_items')->insert([
                    'pedido_id'            => $pedido->id,
                    'producto_variante_id' => $item->producto_variante_id,
                    'nombre_producto'      => $item->nombre_producto,
                    'cantidad'             => $item->cantidad,
                    'precio_unitario'      => $item->precio_unitario,
                    'created_at'           => now(),
                    'updated_at'           => now(),
                ]);
            }

            // 4️⃣  Reducir stock (MateriaPrimas activas con proveedor) — integración SCM
            $materias = MateriaPrima::where('activo', true)
                ->whereNotNull('proveedor_id')
                ->orderByDesc('cantidad_actual')
                ->get();

            foreach ($orden->items as $item) {
                // Tomar la primera materia prima disponible y descontar
                $materia = $materias->first(fn($m) => $m->cantidad_actual > 0);
                if (!$materia) {
                    continue;
                }

                $reduccion  = min($item->cantidad, $materia->cantidad_actual);
                $stockAntes = $materia->cantidad_actual;

                $materia->decrement('cantidad_actual', $reduccion);
                $materia->refresh();

                // 5️⃣  Registrar movimiento de salida (historial SCM)
                Reabastecimiento::create([
                    'materia_prima_id'      => $materia->id,
                    'proveedor_id'          => $materia->proveedor_id,
                    'admin_id'              => Auth::id(),
                    'cantidad_solicitada'   => $reduccion,
                    'stock_antes'           => $stockAntes,
                    'stock_despues'         => $materia->cantidad_actual,
                    'tipo_reabastecimiento' => 'inmediato',
                    'motivo'                => 'otra',
                    'motivo_otro'           => 'Salida automática ERP — Orden #' . $orden->id,
                    'estado'                => 'entregado',
                    'nota'                  => 'Salida automática ERP — Orden #' . $orden->id,
                    'entregado_en'          => now(),
                ]);
            }

            // 6️⃣  Marcar orden como completada
            $orden->update(['estado' => 'completado']);
        });

        return back()->with(
            'success',
            '✅ Orden procesada exitosamente: inventario actualizado, pedido registrado y historial guardado.'
        );
    }

    /* ════════════════════════════════════════════════════════
     *  3.3  VER ESTADO / NIVEL ERP
     *  GET  /admin/erp/estado
     * ════════════════════════════════════════════════════════ */
    public function estadoERP()
    {
        $estado  = EstadoERP::obtener();
        $niveles = EstadoERP::niveles();

        return view('administrador.erp.estado', compact('estado', 'niveles'));
    }

    /* ════════════════════════════════════════════════════════
     *  3.3  ACTUALIZAR NIVEL ERP
     *  PUT  /admin/erp/estado
     * ════════════════════════════════════════════════════════ */
    public function updateEstadoERP(Request $request)
    {
        $request->validate([
            'nivel' => 'required|in:Básico,Integrado,Automatizado,Optimizado',
        ]);

        $estado = EstadoERP::obtener();
        $estado->update(['nivel' => $request->nivel]);

        return back()->with('success', "Nivel ERP actualizado a «{$request->nivel}».");
    }
}
