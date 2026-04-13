<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    public function index()
    {
        $usuarios = User::whereDoesntHave('roles', function ($query) {
            $query->where('name', 'SUPER ADMIN');
        })->withTrashed()->get();
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.usuarios.create', compact('roles'));
    }


    public function store(Request $request)
    {
        //return response()->json($request->all());

        $rules = [
            'rol' => 'required',
            'email' => 'required|string|email|max:255|unique:users',
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'tipo_documento' => 'required|in:DNI,PASAPORTE,CI,RUC',
            'numero_documento' => 'required|string|max:50|unique:users',
            'celular' => 'required|string|max:20',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required|in:MASCULINO,FEMENINO,OTRO',
            'direccion' => 'required|string|max:255',
            'contacto_nombre' => 'required|string|max:255',
            'contacto_telefono' => 'required|string|max:20',
            'contacto_parentesco' => 'required|string|max:100',
        ];

        $messages = [
            'email.unique' => 'El correo electrónico ya está registrado.',
        ];

        $request->validate($rules, $messages);

        $passwordTemporal = Str::random(8);

        $usuario = new User();
        $usuario->name = $request->nombres . ' ' . $request->apellidos;
        $usuario->email = $request->email;
        $usuario->password = $passwordTemporal;
        $usuario->nombres = $request->nombres;
        $usuario->apellidos = $request->apellidos;
        $usuario->tipo_documento = $request->tipo_documento;
        $usuario->numero_documento = $request->numero_documento;
        $usuario->celular = $request->celular;
        $usuario->fecha_nacimiento = $request->fecha_nacimiento;
        $usuario->genero = $request->genero;
        $usuario->direccion = $request->direccion;
        $usuario->contacto_nombre = $request->contacto_nombre;
        $usuario->contacto_telefono = $request->contacto_telefono;
        $usuario->contacto_parentesco = $request->contacto_parentesco;

        $usuario->save();


        $usuario->assignRole($request->rol);

        return redirect()->route('admin.usuarios.index')->with('mensaje', 'USUARIO REGISTRADO...')
            ->with('icono', 'success');
    }

    public function show($id)
    {
        $usuario = User::findOrFail($id);
        $roles = Role::all();
        return view('admin.usuarios.show', compact('usuario', 'roles'));
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        $roles = Role::all();
        return view('admin.usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $request->validate([
            'rol' => 'required',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'tipo_documento' => 'required|in:DNI,PASAPORTE,CI,RUC',
            'numero_documento' => 'required|string|max:50|unique:users,numero_documento,' . $id,
            'celular' => 'required|string|max:20',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required|in:MASCULINO,FEMENINO,OTRO',
            'direccion' => 'required|string|max:255',
            'contacto_nombre' => 'required|string|max:255',
            'contacto_telefono' => 'required|string|max:20',
            'contacto_parentesco' => 'required|string|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $usuario->name = $request->nombres . ' ' . $request->apellidos;
        $usuario->email = $request->email;
        $usuario->nombres = $request->nombres;
        $usuario->apellidos = $request->apellidos;
        $usuario->tipo_documento = $request->tipo_documento;
        $usuario->numero_documento = $request->numero_documento;
        $usuario->celular = $request->celular;
        $usuario->fecha_nacimiento = $request->fecha_nacimiento;
        $usuario->genero = $request->genero;
        $usuario->direccion = $request->direccion;
        $usuario->contacto_nombre = $request->contacto_nombre;
        $usuario->contacto_telefono = $request->contacto_telefono;
        $usuario->contacto_parentesco = $request->contacto_parentesco;

        if ($request->hasFile('foto')) {
            if ($usuario->foto && Storage::disk('public')->exists('usuarios/' . $usuario->foto)) {
                Storage::disk('public')->delete('usuarios/' . $usuario->foto);
            }
            $logoPath = $request->file('foto')->store('usuarios', 'public');
            $usuario->foto = basename($logoPath);
        }

        $usuario->save();
        $usuario->syncRoles($request->rol);

        return redirect()->route('admin.usuarios.index')->with('mensaje', 'USUARIO ACTUALIZADO...')
            ->with('icono', 'success');
    }


    public function perfil()
    {
        $roles = Role::all();
        $usuario = User::find(Auth::user()->id);
        return view('admin.usuarios.perfil', compact('roles', 'usuario'));
    }

    public function perfil_update(Request $request)
    {

        $usuario = User::find($request->id);

        $request->validate([
            'email' => 'required|string|email|max:255|unique:users,email,' . $request->id,
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'tipo_documento' => 'required|in:DNI,PASAPORTE,CI,RUC',
            'numero_documento' => 'required|string|max:50|unique:users,numero_documento,' . $request->id,
            'celular' => 'required|string|max:20',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required|in:MASCULINO,FEMENINO,OTRO',
            'direccion' => 'required|string|max:255',
            'contacto_nombre' => 'required|string|max:255',
            'contacto_telefono' => 'required|string|max:20',
            'contacto_parentesco' => 'required|string|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
            'password_actual' => 'nullable|string',
            'password_nuevo' => 'nullable|string|min:8|required_with:password_actual',
            'password_confirmacion' => 'nullable|string|same:password_nuevo|required_with:password_nuevo',
        ]);

        if ($request->hasFile('foto')) {
            if ($usuario->foto && Storage::disk('public')->exists('usuarios/' . $usuario->foto)) {
                Storage::disk('public')->delete('usuarios/' . $usuario->foto);
            }
            $logoPath = $request->file('foto')->store('usuarios', 'public');
            $usuario->foto = basename($logoPath);
        }

        if ($request->filled('password_actual')) {
            if (!password_verify($request->password_actual, $usuario->password)) {
                return redirect()->back()->with('mensaje', 'La Contraseña actual es Incorrecta...')
                    ->with('icono', 'error');
            } else {
                $usuario->password = $request->password_nuevo;
            }

        }

        $usuario->name = $request->nombres . ' ' . $request->apellidos;
        $usuario->email = $request->email;
        $usuario->nombres = $request->nombres;
        $usuario->apellidos = $request->apellidos;
        $usuario->tipo_documento = $request->tipo_documento;
        $usuario->numero_documento = $request->numero_documento;
        $usuario->celular = $request->celular;
        $usuario->fecha_nacimiento = $request->fecha_nacimiento;
        $usuario->genero = $request->genero;
        $usuario->direccion = $request->direccion;
        $usuario->contacto_nombre = $request->contacto_nombre;
        $usuario->contacto_telefono = $request->contacto_telefono;
        $usuario->contacto_parentesco = $request->contacto_parentesco;

        $usuario->save();

        return redirect()->back()->with('mensaje', 'PERFIL ACTUALIZADO...')
            ->with('icono', 'success');
    }

    public function destroy($id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->id === Auth::user()->id) {
            return redirect()->back()->with('mensaje', 'No Puedes Eliminar tu Propia Cuenta...')
                ->with('icono', 'error');
        } else {
            $usuario->estado = false;
            $usuario->save();
            $usuario->delete();

            return redirect()->route('admin.usuarios.index')->with('mensaje', 'USUARIO ELIMINADO...')
                ->with('icono', 'success');
        }
    }

    public function restore($id)
    {
        $usuario = User::withTrashed()->findOrFail($id);
        $usuario->estado = true;
        $usuario->save();
        $usuario->restore();

        return redirect()->route('admin.usuarios.index')->with('mensaje', 'USUARIO RESTAURADO...')
            ->with('icono', 'success');
    }
}
