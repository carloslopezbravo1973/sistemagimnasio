<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Cliente;
use App\Models\Suscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Milon\Barcode\Facades\DNS2DFacade as DNS2D;
use Barryvdh\DomPDF\Facade\PDF;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ClienteController extends Controller
{

    public function index()
    {
        //$token = Str::random(20);

        //$codigo = QrCode::size(100)->generate($token);

        $clientes = Cliente::all();
        return view('admin.clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('admin.clientes.create');
    }

    public function store(Request $request)
    {
        //return response()->json($request->all());

        $request->validate([
            'nombres' => 'required',
            'numero_documento' => 'required|unique:clientes',
            'email' => 'required',
            'celular' => 'required',
            'genero' => 'required|in:MASCULINO,FEMENINO,OTRO',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $cliente = new Cliente();
        $cliente->nombres = $request->nombres;
        $cliente->numero_documento = $request->numero_documento;
        $cliente->email = $request->email;
        $cliente->celular = $request->celular;
        $cliente->genero = $request->genero;
        $cliente->estado = 'ACTIVO';

        $passwordTemporal = Str::random(10);

        $token = Str::random(40); // Genera una cadena alfanumérica segura

        $number = mt_rand(1000000000, 9999999999);

        if ($this->clienteCodeExists($number)) {
            $number = mt_rand(1000000000, 9999999999);
        }

        $cliente->codigo_qr = $passwordTemporal;

        $logoPath = $request->file('foto')->store('clientes', 'public');
        $cliente->foto = basename($logoPath);

        $cliente->save();

        return redirect()->route('admin.clientes.index')->with('mensaje', 'CLIENTE REGISTRADO...')
            ->with('icono', 'success');
    }

    public function show(Cliente $cliente)
    {
        //
    }

    public function edit($id)
    {
        $cliente = Cliente::find($id);
        return view('admin.clientes.edit', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);

        $request->validate([
            'nombres' => 'required',
            'numero_documento' => 'required|unique:clientes,numero_documento,' . $id,
            'email' => 'required',
            'celular' => 'required',
            'genero' => 'required|in:MASCULINO,FEMENINO,OTRO',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
            'estado' => 'required|in:ACTIVO,INACTIVO',

        ]);

        $cliente->nombres = $request->nombres;
        $cliente->numero_documento = $request->numero_documento;
        $cliente->email = $request->email;
        $cliente->celular = $request->celular;
        $cliente->genero = $request->genero;
        $cliente->estado = $request->estado;

        if ($request->hasFile('foto')) {
            if ($cliente->foto && Storage::disk('public')->exists('clientes/' . $cliente->foto)) {
                Storage::disk('public')->delete('clientes/' . $cliente->foto);
            }
            $logoPath = $request->file('foto')->store('clientes', 'public');
            $cliente->foto = basename($logoPath);
        }

        $cliente->save();

        return redirect()->route('admin.clientes.index')->with('mensaje', 'CLIENTE ACTUALIZADO...')
            ->with('icono', 'success');
    }

    public function clienteCodeExists($number)
    {
        return Cliente::where('codigo_qr', $number)->exists();
    }

    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);

        $suscripciones = Suscripcion::where('cliente_id', $cliente->id)->count();

        if ($suscripciones > 0) {
            return redirect()->back()->with('mensaje', 'El Cliente no puede ser Eliminado, tiene Suscripciones Asociadas')
                ->with('icono', 'error');
        }

        if ($cliente->foto && Storage::disk('public')->exists('clientes/' . $cliente->foto)) {
            Storage::disk('public')->delete('clientes/' . $cliente->foto);
        }

        $cliente->delete();

        return redirect()->route('admin.clientes.index')->with('mensaje', 'CLIENTE ELIMINADO...')
            ->with('icono', 'success');
    }

    public function imprimir_factura($id)
    {
        $cliente = Cliente::findOrFail($id);

        $barcodePNG = 'data:image/png;base64,' . DNS2D::getBarcodePNG($cliente->codigo_qr, 'QRCODE');

        $pdf = PDF::loadView('admin.clientes.tarjeta_pdf', compact('cliente', 'barcodePNG'));

        $pdf->setOptions([
            'dpi' => 120,
            'defaultPaperSize' => [0, 0, 226.77, 0],
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'sans-serif'
        ]);

        $pdf->setPaper([0, 0, 500, 300]);

        return $pdf->stream('tarjeta.pdf');
    }


    public function reporte()
    {
        $ajuste = Ajuste::first();
        $clientes = Cliente::get();

        $pdf = PDF::loadView('admin.clientes.reporte', compact('clientes', 'ajuste'));

        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'sans-serif'
        ]);

        $pdf->setPaper('letter', 'portrait');

        return $pdf->stream();
    }
}
