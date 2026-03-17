<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration {
    public function up(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Roles ERP nuevos ──────────────────────────────
        foreach (['ventas', 'logistica'] as $nombre) {
            Role::firstOrCreate(['name' => $nombre, 'guard_name' => 'web']);
        }

        // ── Permisos granulares ERP ───────────────────────
        $permisos = [
            'erp.dashboard',
            'erp.ordenes.ver',
            'erp.ordenes.crear',
            'erp.ordenes.procesar',
            'erp.metricas.ver',
            'erp.estado.editar',
        ];

        foreach ($permisos as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        // ── Asignar permisos por rol ──────────────────────
        $admin    = Role::where('name', 'administrador')->first();
        $ventas   = Role::where('name', 'ventas')->first();
        $logistica = Role::where('name', 'logistica')->first();

        $admin?->syncPermissions($permisos);

        $ventas?->syncPermissions([
            'erp.dashboard',
            'erp.ordenes.ver',
            'erp.ordenes.crear',
            'erp.metricas.ver',
        ]);

        $logistica?->syncPermissions([
            'erp.dashboard',
            'erp.ordenes.ver',
            'erp.ordenes.procesar',
            'erp.metricas.ver',
        ]);
    }

    public function down(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        Role::whereIn('name', ['ventas', 'logistica'])->delete();
    }
};
