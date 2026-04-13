<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Asistencia;
use App\Models\Cliente;
use App\Models\Promocion;
use App\Models\Suscripcion;
use App\Models\Tarifa;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SuscripcionController extends Controller
{

    public function index()
    {
        $ajuste = Ajuste::first();
        $suscripciones = Suscripcion::get();
        return view('admin.suscripciones.index', compact('suscripciones', 'ajuste'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        $tarifas = Tarifa::all();
        $promociones = Promocion::all();
        $ajuste = Ajuste::first();
        return view('admin.suscripciones.create', compact('clientes', 'tarifas', 'promociones', 'ajuste'));
    }

    public function store(Request $request)
    {
        //return response()->json($request->all());

        $request->validate([
            'cliente_id' => 'required',
            'tarifa_id' => 'required',
            'promocion_id' => 'nullable',
            'fecha_inicio' => 'required',
        ]);

        $suscripcion = new Suscripcion();

        $suscripcion->cliente_id = $request->cliente_id;
        $suscripcion->tarifa_id = $request->tarifa_id;
        $suscripcion->promocion_id = $request->promocion_id;
        $suscripcion->fecha_inicio = $request->fecha_inicio;

        $tarifa_tipo = Tarifa::where('id', $request->tarifa_id)->get();


        foreach ($tarifa_tipo as $tarifa) {
            $cantidad_semanas = 0;
            $cantidad_meses = 0;
            $cantidad_anios = 0;
            $cantidad_semanas = $tarifa->cantidad * 7;
            $cantidad_meses = $tarifa->cantidad * 1;
            $cantidad_anios = $tarifa->cantidad * 1;
            $precio_final = $tarifa->costo;

            if ($tarifa->tipo == "SEMANAS" && $cantidad_semanas > 0) {
                $tomorrow = Carbon::now()->addDays($cantidad_semanas);
                $suscripcion->fecha_final = $tomorrow;
                $suscripcion->precio_total = $precio_final;
            }

            if ($tarifa->tipo == "MESES" && $cantidad_meses > 0) {
                $meses = Carbon::now()->addMonths($cantidad_meses);
                $suscripcion->fecha_final = $meses;
                $suscripcion->precio_total = $precio_final;
            }

            if ($tarifa->tipo == "AÑOS" && $cantidad_anios > 0) {
                $years = Carbon::now()->addYears($cantidad_anios);
                $suscripcion->fecha_final = $years;
                $suscripcion->precio_total = $precio_final;
            }
        }

        $suscripcion->save();

        return redirect()->route('admin.suscripciones.index')->with('mensaje', 'SUSCRIPCION REGISTRADA VENCE EL: ' . $suscripcion->fecha_final->format('d-m-Y') . '...')
            ->with('icono', 'success');
    }

    public function buscar_grado($id)
    {
        $ajuste = Ajuste::first();
        $promocion = Tarifa::with('promociones')->find($id);

        $estado_promo = $promocion->promociones->where('estado', true)->first();

        if (!$promocion) {
            return response()->json(['error' => 'Estudiante no Encontrado']);
        }

        $promocion->estado = $estado_promo;

        $promocion->valor = $ajuste->divisa;

        return response()->json($promocion);
    }

    public function buscar_promocion($id)
    {
        $ajuste = Ajuste::first();
        $promocion = Promocion::with('tarifa')->find($id);

        return view('admin.suscripciones.buscar_promocion', compact('promocion', 'ajuste'));
    }

    public function edit($id)
    {
        $suscripcion = Suscripcion::findOrFail($id);

        return view('admin.suscripciones.edit', compact('suscripcion'));
    }

    public function update(Request $request, $id)
    {
        //return response()->json($request->all());

        $request->validate([
            'estado' => 'required',
        ]);

        $suscripcion = Suscripcion::findOrFail($id);

        $suscripcion->estado = $request->estado;
        $suscripcion->save();

        return redirect()->route('admin.suscripciones.index')->with('mensaje', 'SUSCRIPCION ACTUALIZADA...')
            ->with('icono', 'success');
    }

    public function destroy($id)
    {
        $suscripcion = Suscripcion::findOrFail($id);

        $asistencias = Asistencia::where('suscripcion_id', $suscripcion->id)->count();

        if ($asistencias > 0) {
            return redirect()->back()->with('mensaje', 'La Suscripcion no puede ser Eliminada, tiene Asistencias Asociadas...')
                ->with('icono', 'error');
        }

        $suscripcion->delete();
        return redirect()->route('admin.suscripciones.index')->with('mensaje', 'SUSCRIPCION ELIMINADA...')
            ->with('icono', 'success');
    }
}
