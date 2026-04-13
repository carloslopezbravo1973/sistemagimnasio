<?php

namespace Database\Seeders;

use App\Models\Tarifa;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Ajuste;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([RoleSeeder::class]);

        User::create([
            'name' => 'Carlos Lopez',
            'email' => 'admin@admin.com',
            'password' => Hash::make('12345678'),
            'nombres' => 'Carlos',
            'apellidos' => 'Lopez',
            'tipo_documento' => 'CI',
            'numero_documento' => '12345678',
            'celular' => '987654321',
            'fecha_nacimiento' => '1990-01-01',
            'genero' => 'MASCULINO',
            'direccion' => 'Av. Siempre Viva 123',
            'contacto_nombre' => 'Juan Lopez',
            'contacto_telefono' => '987654321',
            'contacto_parentesco' => 'Hermano',
            'estado' => true
        ])->assignRole('SUPER ADMIN');

        User::create([
            'name' => 'Lucia Tejerina',
            'email' => 'lucia@text.com',
            'password' => Hash::make('12345678'),
            'nombres' => 'Lucia',
            'apellidos' => 'Tejerina',
            'tipo_documento' => 'PASAPORTE',
            'numero_documento' => '567456',
            'celular' => '123455',
            'fecha_nacimiento' => '1998-01-01',
            'genero' => 'FEMENINO',
            'direccion' => 'Av. Sucre 1739',
            'contacto_nombre' => 'Julio Tejerina',
            'contacto_telefono' => '987314321',
            'contacto_parentesco' => 'Hermano',
            'estado' => true
        ])->assignRole('ADMINISTRADOR');

        Ajuste::create([
            'nombre' => 'SISTEMA DE GIMNASIO',
            'descripcion' => 'Servicio de gimnasio en general',
            'sucursal' => 'Tarija',
            'direccion' => 'Daniel Campos Nro. 1638',
            'telefono' => '71872576',
            'divisa' => 'Bs',
            'correo_electronico' => 'alito@gmail.com',
            'pagina_web' => 'https://alito.com',
            'logo' => 'nczZ71lIGqBZsDFeffU858918ZDFExB8adi6vsGT.jpg',
        ]);

        Tarifa::create([
            'nombre' => 'Plan Basico',
            'cantidad' => '3',
            'costo' => '130',
            'tipo' => 'SEMANAS',
        ]);

        Tarifa::create([
            'nombre' => 'Plan Trimestral',
            'cantidad' => '3',
            'costo' => '100',
            'tipo' => 'MESES',
        ]);

        Tarifa::create([
            'nombre' => 'Plan Anual',
            'cantidad' => '1',
            'costo' => '500',
            'tipo' => 'AÑOS',
        ]);
    }
}
