<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Suscripcion;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{

    public function index()
    {
        $suscripciones = Suscripcion::all();
        return view('admin.asistencias.index', compact('suscripciones'));
    }

    public function buscar_suscripciones($id)
    {
        $suscripcion = Suscripcion::with('cliente', 'tarifa')->find($id);
        $hora_duplicada = Asistencia::where('suscripcion_id', $suscripcion->id)->first();

        return view('admin.asistencias.buscar_suscripciones', compact('suscripcion', 'hora_duplicada'));
    }

    public function store(Request $request)
    {
        //return response()->json($request->all());

        $request->validate([
            'id_suscripcion' => 'required',
        ]);

        $fecha_hora = Carbon::now();
        $hora_asistencia = Asistencia::where('suscripcion_id', $request->id_suscripcion)->where('fecha_asistencia', $request->fecha_asistencia)->first();

        if ($hora_asistencia) {
            return redirect()->back()
                ->with('mensaje', 'LA ASISTENCIA YA ESTA REGISTRADA...')
                ->with('icono', 'error');
        }

        $asistencia = new Asistencia();

        $asistencia->suscripcion_id = $request->id_suscripcion;
        $asistencia->hora_ingreso = $fecha_hora->toTimeString();
        //$asistencia->hora_salida = $fecha_hora->toTimeString();
        $asistencia->tipo = "INGRESO";
        $asistencia->fecha_asistencia = $request->fecha_asistencia;
        $asistencia->save();

        return redirect()->back()->with('mensaje', 'ASISTENCIA REGISTRADA...')
            ->with('icono', 'success');
    }

    public function registrar(Request $request, $id)
    {
        $fecha_hora = Carbon::now();
        $fecha_actual = Carbon::today();

        $asistencia = new Asistencia();

        $asistencia->suscripcion_id = $request->asistencia_id;
        $asistencia->hora_ingreso = $fecha_hora->toTimeString();
        //$asistencia->hora_salida = $fecha_hora->toTimeString();
        $asistencia->tipo = "INGRESO";
        $asistencia->fecha_asistencia = $fecha_actual;

        $asistencia->save();

        $promocion = Suscripcion::with('cliente', 'tarifa')->find($id);

        $cantidad = 0;
        $semanas = $promocion->tarifa->tipo == 'SEMANAS' ? $cantidad = $promocion->tarifa->cantidad * 7 : '';
        $meses = $promocion->tarifa->tipo == 'MESES' ? $cantidad = $promocion->tarifa->cantidad * 30 : '';
        $year = $promocion->tarifa->tipo == 'AÑOS' ? $cantidad = $promocion->tarifa->cantidad * 360 : '';

        if ($semanas) {
            $promocion->dias_restantes = $semanas;
        } elseif ($meses) {
            $promocion->dias_restantes = $meses;
        } elseif ($year) {
            $promocion->dias_restantes = $year;
        } else {
            $promocion->dias_restantes = $cantidad;
        }

        $promocion->fecha_inicio = Carbon::parse($promocion->fecha_inicio)->format('d-m-Y');
        $promocion->fecha_final = Carbon::parse($promocion->fecha_final)->format('d-m-Y');



        $promocion->hora_ingreso = $fecha_hora->toTimeString();
        $promocion->hora_salida = $hora_asistencia->hora_salida;


        if (!$promocion) {
            return response()->json(['error' => 'Suscripcion no Encontrada']);
        }

        $promocion->foto_url = asset('storage/clientes/' . $promocion->cliente->foto);

        return response()->json($promocion);
    }

    public function registro(Request $request)
    {
        $request->validate([
            'codigo' => 'required',
        ]);

        $fecha_hora = Carbon::now();

        $suscripcion = Suscripcion::whereHas('cliente', function ($query) use ($request) {
            $query->where('codigo_qr', $request->codigo);
        })->first();

        $hora_asistencia = Asistencia::where('codigo_qr', $request->codigo)->where('fecha_asistencia', $request->fecha_asistencia)->first();

        if ($hora_asistencia) {
            return redirect()->back()
                ->with('mensaje', 'LA ASISTENCIA YA ESTA REGISTRADA...')
                ->with('icono', 'error');
        }

        $asistencia = new Asistencia();

        $asistencia->suscripcion_id = $suscripcion->id;
        $asistencia->codigo_qr = $request->codigo;
        $asistencia->hora_ingreso = $fecha_hora->toTimeString();
        $asistencia->tipo = "INGRESO";
        $asistencia->fecha_asistencia = $request->fecha_asistencia;
        $asistencia->save();

        return redirect()->back()->with('mensaje', 'ASISTENCIA REGISTRADA...')
            ->with('icono', 'success');
    }

    public function update(Request $request, $id)
    {
        $fecha_hora = Carbon::now();

        $asistencia = Asistencia::findOrFail($id);

        $tipo = $asistencia->where('tipo', 'SALIDA')->where('suscripcion_id', $asistencia->suscripcion_id)->first();

        if ($tipo) {
            return redirect()->back()
                ->with('mensaje', 'LA ASISTENCIA YA ESTA REGISTRADA...')
                ->with('icono', 'error');
        }

        $asistencia->hora_salida = $fecha_hora->toTimeString();
        $asistencia->tipo = "SALIDA";

        $asistencia->save();

        return redirect()->back()->with('mensaje', 'ASISTENCIA ACTUALIZADA...')
            ->with('icono', 'success');
    }


    public function validar(Request $request)
    {

        $fecha_hora = Carbon::now();
        $fecha_actual = Carbon::today();

        $suscripcion = Suscripcion::query()
            ->whereHas('cliente', function ($query) use ($request) {
                $query->where('codigo_qr', $request->qr_code)
                ->where('estado', 'ACTIVO');
            })
            ->with('cliente', 'tarifa')
            ->where('estado', true)
            ->first();


        if (!$suscripcion) {
             return response()->json([
                'ok' => false,
                'message' => 'EL CODIGO QR NO ESTA REGISTRAD0...',
                'icon' => 'error',
            ], 400);
        }

        $fecha_asistencia = Asistencia::where('codigo_qr', $request->qr_code)->where('fecha_asistencia', $fecha_actual)->where('suscripcion_id', $suscripcion->id)->first();
        if ($fecha_asistencia == !null) {
            return response()->json([
                'ok' => false,
                'message' => 'LA ASISTENCIA YA ESTA REGISTRADA...',
                'icon' => 'error',
            ], 400);
        }

        $suscripcion->fecha_asistencia = $fecha_actual->format('d-m-Y');

        $suscripcion->foto_url = asset('storage/clientes/' . $suscripcion->cliente->foto);

        $suscripcion->hora_ingreso = $fecha_hora->toTimeString() ?? '';

        $suscripcion->tipoestado = "INGRESO";

        $suscripcion->fecha_inicio = Carbon::parse($suscripcion->fecha_inicio)->format('d-m-Y');
        $suscripcion->fecha_final = Carbon::parse($suscripcion->fecha_final)->format('d-m-Y');

        $cantidad = 0;
        $semanas = $suscripcion->tarifa->tipo == 'SEMANAS' ? $cantidad = $suscripcion->tarifa->cantidad * 7 : '';
        $meses = $suscripcion->tarifa->tipo == 'MESES' ? $cantidad = $suscripcion->tarifa->cantidad * 30 : '';
        $year = $suscripcion->tarifa->tipo == 'AÑOS' ? $cantidad = $suscripcion->tarifa->cantidad * 360 : '';

        if ($semanas) {
            $suscripcion->dias_restantes = $semanas;
        } elseif ($meses) {
            $suscripcion->dias_restantes = $meses;
        } elseif ($year) {
            $suscripcion->dias_restantes = $year;
        } else {
            $suscripcion->dias_restantes = $cantidad;
        }

        $asistencia = new Asistencia();
        $asistencia->suscripcion_id = $suscripcion->id;
        $asistencia->codigo_qr = $request->qr_code;
        $asistencia->hora_ingreso = $fecha_hora->toTimeString();
        $asistencia->tipo = "INGRESO";
        $asistencia->fecha_asistencia = $fecha_actual;
        $asistencia->save();

        return response()->json($suscripcion);

    }

}
