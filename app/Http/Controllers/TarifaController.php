<?php

namespace App\Http\Controllers;

use App\Models\Promocion;
use App\Models\Tarifa;
use Illuminate\Http\Request;
use App\Models\Ajuste;
use Barryvdh\DomPDF\Facade\PDF;

class TarifaController extends Controller
{

    public function index()
    {
        $ajuste = Ajuste::first();
        $tarifas = Tarifa::all();
        return view('admin.tarifas.index', compact('tarifas', 'ajuste'));
    }


    public function create()
    {
        return view('admin.tarifas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'tipo' => 'required',
            'costo' => 'required',
            'cantidad' => 'required',
        ]);

        $tarifa = new Tarifa();
        $tarifa->nombre = $request->nombre;
        $tarifa->tipo = $request->tipo;
        $tarifa->costo = $request->costo;
        $tarifa->cantidad = $request->cantidad;
        $tarifa->save();

        return redirect()->route('admin.tarifas.index')->with('mensaje', 'PLAN REGISTRADO...')
            ->with('icono', 'success');
    }

    public function show(Tarifa $tarifa)
    {
        //
    }

    public function edit($id)
    {
        $tarifa = Tarifa::findOrFail($id);
        return view('admin.tarifas.edit', compact('tarifa'));
    }

    public function update(Request $request, $id)
    {
        $tarifa = Tarifa::findOrFail($id);

        $request->validate([
            'nombre' => 'required',
            'costo' => 'required',
        ]);

        $tarifa->nombre = $request->nombre;
        $tarifa->costo = $request->costo;
        $tarifa->save();

        return redirect()->route('admin.tarifas.index')->with('mensaje', 'PLAN ACTUALIZADO...')
            ->with('icono', 'success');
    }

    public function destroy($id)
    {
        $tarifa = Tarifa::findOrFail($id); 

        $promociones = Promocion::where('tarifa_id', $tarifa->id)->count();
        $suscripciones = $tarifa->suscripciones()->count();

        if ($promociones > 0 || $suscripciones > 0) {
            return redirect()->back()->with('mensaje', 'El Plan no puede ser Eliminado, tiene Tablas Asociadas...')
                ->with('icono', 'error');
        }

        $tarifa->delete();

        return redirect()->route('admin.tarifas.index')->with('mensaje', 'PLAN ELIMINADO...')
            ->with('icono', 'success');
    }


     public function reporte()
    {
        $ajuste = Ajuste::first();
        $tarifas = Tarifa::get();

        $pdf = PDF::loadView('admin.tarifas.reporte', compact('tarifas', 'ajuste'));

        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'sans-serif'
        ]);

        $pdf->setPaper('letter', 'portrait');

        return $pdf->stream();
    }
}
