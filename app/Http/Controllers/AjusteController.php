<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AjusteController extends Controller
{

    public function index()
    {
        $jsonData = file_get_contents('https://api.hilariweb.com/divisas');
        $divisas = json_decode($jsonData, true);
        $ajustes = Ajuste::first();
        return view('admin.ajustes.index', compact('ajustes', 'divisas'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //return response()->json($request->all());

        $ajuste = Ajuste::first();

        $rules = [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'divisa' => 'required|string|max:255',
            'correo_electronico' => 'required|email|max:255',
            'pagina_web' => 'nullable|url|max:255',
            'sucursal' => 'required|string',
        ];

        if (!$ajuste || !$ajuste->logo) {
            $rules['logo'] = 'required|image|mimes:jpg,jpeg,png';
        } else {
            $rules['logo'] = 'nullable|image|mimes:jpg,jpeg,png';
        }

        $request->validate($rules);

        if (!$ajuste) {
            $ajuste = new Ajuste();
        }

        $ajuste->nombre = strtoupper($request->nombre);
        $ajuste->descripcion = $request->descripcion;
        $ajuste->direccion = $request->direccion;
        $ajuste->telefono = $request->telefono;
        $ajuste->divisa = $request->divisa;
        $ajuste->correo_electronico = $request->correo_electronico;
        $ajuste->pagina_web = $request->pagina_web;
        $ajuste->sucursal = $request->sucursal;

        if ($request->hasFile('logo')) {
            if ($ajuste->logo && Storage::disk('public')->exists($ajuste->logo)) {
                Storage::disk('public')->delete($ajuste->logo);
            }
            $logoPath = $request->file('logo')->store('logos', 'public');
            $ajuste->logo = $logoPath;
        }

        $ajuste->save();

        return redirect()->back()
            ->with('mensaje', 'CONFIGURACION REGISTRADA...')
            ->with('icono', 'success');
    }

    public function show(Ajuste $ajuste)
    {
        //
    }

    public function edit(Ajuste $ajuste)
    {
        //
    }

    public function update(Request $request, Ajuste $ajuste)
    {
        //
    }

    public function destroy(Ajuste $ajuste)
    {
        //
    }
}
