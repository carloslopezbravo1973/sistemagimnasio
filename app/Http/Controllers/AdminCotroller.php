<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Asistencia;
use App\Models\Cliente;
use App\Models\Promocion;
use App\Models\Suscripcion;
use App\Models\Tarifa;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class AdminCotroller extends Controller
{
    public function index()
    {
        $total_roles = Role::count();
        $total_clientes = Cliente::count();
        $total_planes = Tarifa::count();
        $total_promociones = Promocion::count();
        $total_suscripciones = Suscripcion::count();
        $total_asistencias = Asistencia::count();
        $ajuste = Ajuste::first();

        $total_usuarios = User::whereDoesntHave('roles', function ($query) {
            $query->where('name', 'SUPER ADMIN');
        })->withTrashed()->count();

        $asistencias_por_mes = Asistencia::selectRaw(
            'MONTH(created_at) as mes, COUNT(*) as total'
        )
            ->groupBy('mes')
            ->orderBy('mes', 'asc')
            ->get()
            ->keyBy('mes')
            ->toArray();

        $asistecias_data = array_fill(1, 12, 0);
        foreach ($asistencias_por_mes as $mes => $data) {
            $asistecias_data[$mes] = $data['total'];
        }

        $ingresos_suscripcion = Suscripcion::selectRaw('MONTH(created_at) as month, SUM(precio_total) as total')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->keyBy('month')
            ->toArray();

        $ingresos_data = array_fill(1, 12, 0);
        foreach ($ingresos_suscripcion as $month => $data) {
            $ingresos_data[$month] = $data['total'];
        }

        $clientes = Cliente::all();
        $suscripcionesPorGestion = Suscripcion::select(DB::raw('COUNT(*) as total_gestion'), 'cliente_id')
        ->groupBy('cliente_id')
        ->get();

        $clientesArray = $clientes->pluck('nombres')->toArray();
        $datosArray = $suscripcionesPorGestion->pluck('total_gestion')->toArray();

        $tarifas = Tarifa::all();

        return view('admin.index', compact(
            'total_roles',
            'total_clientes',
            'total_planes',
            'total_promociones',
            'total_suscripciones',
            'total_usuarios',
            'total_asistencias',
            'asistecias_data',
            'ajuste',
            'clientesArray',
            'datosArray',
            'tarifas',
            'ingresos_data'
        ));
    }
}
