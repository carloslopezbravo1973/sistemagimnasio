<?php

namespace App\Http\Controllers;

use App\Models\DetallePromocion;
use App\Models\Promocion;
use App\Models\Tarifa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Ajuste;
use Carbon\Carbon;

class PromocionController extends Controller
{

    public function index()
    {
        $promociones = Promocion::with('tarifa', 'detallePromociones')->get();
        $ajuste = Ajuste::first();
        return view('admin.promociones.index', compact('promociones', 'ajuste'));
    }


    public function create()
    {
        $tarifas = Tarifa::all();
        return view('admin.promociones.create', compact('tarifas'));
    }

    public function store(Request $request)
    {
        //return response()->json($request->all());

        $request->validate([
            'nombre' => 'required',
            'tarifa_id' => 'required',
            'precio' => 'required',
            'fecha_inicio' => 'required',
            'fecha_final' => 'required',
            'descripcion' => 'nullable',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
            'beneficios' => 'required',
        ]);

        $promocion = new Promocion();

        $promocion->nombre = $request->nombre;
        $promocion->tarifa_id = $request->tarifa_id;
        $promocion->precio = $request->precio;
        $promocion->fecha_inicio = $request->fecha_inicio;
        $promocion->fecha_final = $request->fecha_final;
        $promocion->descripcion = $request->descripcion;

        $logoPath = $request->file('foto')->store('promociones', 'public');
        $promocion->foto = basename($logoPath);

        $promocion->save();

        $beneficios = $request->beneficios;

        foreach ($beneficios as $beneficio) {
            DetallePromocion::create([
                'promocion_id' => $promocion->id,
                'beneficios' => $beneficio
            ]);
        }

        return redirect()->route('admin.promociones.index')->with('mensaje', 'PROMOCION REGISTRADA...')
            ->with('icono', 'success');
    }

    public function show(Promocion $promocion)
    {
        //
    }

    public function edit($id)
    {
        $promocion = Promocion::findOrFail($id);
        $tarifas = Tarifa::all();
        $detalle_Promociones = DetallePromocion::where('promocion_id', $id)->get();

        return view('admin.promociones.edit', compact('promocion', 'tarifas', 'detalle_Promociones'));
    }

    public function update(Request $request, $id)
    {
        //return response()->json($request->all());

        $fecha_estado = Carbon::today();

        $request->validate([
            'nombre' => 'required',
            'tarifa_id' => 'required',
            'precio' => 'required',
            'fecha_inicio' => 'required',
            'fecha_final' => 'required',
            'descripcion' => 'nullable',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
            'estado' => 'required',
            'beneficios' => 'required',
        ]);

        $promocion = Promocion::findOrFail($id);

        $promocion->nombre = $request->nombre;
        $promocion->tarifa_id = $request->tarifa_id;
        $promocion->precio = $request->precio;
        $promocion->fecha_inicio = $request->fecha_inicio;
        $promocion->fecha_final = $request->fecha_final;
        $promocion->estado = $request->estado;
        $promocion->descripcion = $request->descripcion;

        if ($request->hasFile('foto')) {
            if ($promocion->foto && Storage::disk('public')->exists('promociones/' . $promocion->foto)) {
                Storage::disk('public')->delete('promociones/' . $promocion->foto);
            }
            $logoPath = $request->file('foto')->store('promociones', 'public');
            $promocion->foto = basename($logoPath);
        }

        $promocion->save();

        $beneficios = $request->beneficios;

        DetallePromocion::where('promocion_id', $promocion->id)->delete();

        foreach ($beneficios as $beneficio) {
            DetallePromocion::create([
                'promocion_id' => $promocion->id,
                'beneficios' => $beneficio
            ]);
        }

        return redirect()->route('admin.promociones.index')->with('mensaje', 'PROMOCION ACTUALIZADA...')
            ->with('icono', 'success');
    }

    public function destroy($id)
    {
        $promocion = Promocion::findOrFail($id);

        $suscripciones = $promocion->suscripciones();

        if ($suscripciones->count() > 0) {
            return redirect()->back()->with('mensaje', 'La Promocion no puede ser Eliminada, tiene Suscripciones Asociadas')
                ->with('icono', 'error');
        }

        if ($promocion->foto && Storage::disk('public')->exists('promociones/' . $promocion->foto)) {
            Storage::disk('public')->delete('promociones/' . $promocion->foto);
        }

        $promocion->detallePromociones()->delete();
        $promocion->delete();

        return redirect()->route('admin.promociones.index')->with('mensaje', 'PROMOCION ELIMINADA...')
            ->with('icono', 'success');
    }
}
