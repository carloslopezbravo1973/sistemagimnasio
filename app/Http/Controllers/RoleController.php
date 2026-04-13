<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Barryvdh\DomPDF\Facade\PDF;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{

    public function index()
    {
        $roles = Role::all();
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('admin.roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles',
        ]);

        $rol = new Role();
        $rol->name = strtoupper($request->name);
        $rol->guard_name = "web";

        $rol->save();

        return redirect()->route('admin.roles.index')->with('mensaje', 'ROL REGISTRADO...')
            ->with('icono', 'success');
    }

    public function show(string $id)
    {
        //
    }

    public function permisos($id)
    {
        $rol = Role::findOrFail($id);
        $permisos = Permission::all()->groupBy(function($permiso) {
            if (stripos($permiso->name, 'ajustes') !== false) { return 'AJUSTES'; }
            if (stripos($permiso->name, 'roles') !== false) { return 'ROLES'; }
            if (stripos($permiso->name, 'usuarios') !== false) { return 'USUARIOS'; }
            if (stripos($permiso->name, 'tarifas') !== false) { return 'TARIFAS'; }
            if (stripos($permiso->name, 'clientes') !== false) { return 'CLIENTES'; } 
            if (stripos($permiso->name, 'promociones') !== false) { return 'PROMOCIONES'; }
            if (stripos($permiso->name, 'suscripciones') !== false) { return 'SUSCRIPCIONES'; }
            if (stripos($permiso->name, 'asistencias') !== false) { return 'ASISTENCIAS'; } 
            if (stripos($permiso->name, 'backups') !== false) { return 'BACKUPS'; }
        });
        return view('admin.roles.permisos', compact('rol', 'permisos'));
    }

    public function update_permisos(Request $request, $id)
    {
        $rol = Role::findOrFail($id);
        $rol->permissions()->sync($request->input('permisos'));

        return redirect()->route('admin.roles.index')->with('mensaje', 'PERMISOS ACTUALIZADOS...')
            ->with('icono', 'success');
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        return view('admin.roles.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
        ]);

        $rol = Role::findOrFail($id);
        $rol->name = strtoupper($request->name);

        $rol->save();

        return redirect()->route('admin.roles.index')->with('mensaje', 'ROL ACTUALIZADO...')
            ->with('icono', 'success');
    }

    public function destroy($id)
    {
        $rol = Role::findOrFail($id);

        $usuarios_asociados = User::role($rol->name)->count();

        if ($usuarios_asociados > 0) {
            return redirect()->route('admin.roles.index')->with('mensaje', 'El Rol no puede ser Eliminado porque tiene Usuarios Asociados...')
                ->with('icono', 'error');
        }

        $rol->delete();

        return redirect()->route('admin.roles.index')->with('mensaje', 'ROL ELIMINADO...')
            ->with('icono', 'success');
    }


    public function reporte()
    {
        $ajuste = Ajuste::first();
        $roles = Role::get();

        $pdf = PDF::loadView('admin.roles.reporte', compact('roles', 'ajuste'));

        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'sans-serif'
        ]);

        $pdf->setPaper('letter', 'portrait');

        return $pdf->stream();
    }
}
