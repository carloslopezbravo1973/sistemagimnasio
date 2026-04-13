<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $super_admin = Role::create(['name' => 'SUPER ADMIN']);
        Role::create(['name' => 'ADMINISTRADOR']);
        Role::create(['name' => 'OPERADOR']);
        Role::create(['name' => 'SECRETARIA']);

        //---- PERMISOS CONFIGURACIONES -------------

        Permission::create(['name' => 'Modulo Ajustes'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Registrar Ajustes'])->syncRoles([$super_admin]);


        //---- PERMISOS ROLES -------------

        Permission::create(['name' => 'Modulo Roles'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Reporte de Roles'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Crear Roles'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Registrar Roles'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Editar Roles'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Actualizar Roles'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Permisos Roles'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Registrar Permisos Roles'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Eliminar Roles'])->syncRoles([$super_admin]);


        //---- PERMISOS USUARIOS -------------

        Permission::create(['name' => 'Modulo Usuarios'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Crear Usuarios'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Registrar Usuarios'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Reataurar Usuarios'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Ver Usuarios'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Editar Usuarios'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Actualizar Usuarios'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Eliminar Usuarios'])->syncRoles([$super_admin]);



        //---- PERMISOS CLIENTES -------------

        Permission::create(['name' => 'Modulo Clientes'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Reporte Clientes'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Crear Clientes'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Registrar Clientes'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Editar Clientes'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Actualizar Clientes'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Eliminar Clientes'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Credencial Clientes'])->syncRoles([$super_admin]);


        //---- PERMISOS TARIFAS -------------

        Permission::create(['name' => 'Modulo Tarifas'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Reporte Tarifas'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Crear Tarifas'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Registrar Tarifas'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Editar Tarifas'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Actualizar Tarifas'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Eliminar Tarifas'])->syncRoles([$super_admin]);


        //---- PERMISOS PROMOCIONES -------------

        Permission::create(['name' => 'Modulo Promociones'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Crear Promociones'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Registrar Promociones'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Editar Promociones'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Actualizar Promociones'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Eliminar Promociones'])->syncRoles([$super_admin]);


        //---- PERMISOS SUSCRIPCIONES -------------

        Permission::create(['name' => 'Modulo Suscripciones'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Crear Suscripciones'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Registrar Suscripciones'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Editar Suscripciones'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Actualizar Suscripciones'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Eliminar Suscripciones'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Suscripciones Buscar Tarifa'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Suscripciones Buscar Promocion'])->syncRoles([$super_admin]);


        //---- PERMISOS ASISTENCIAS -------------

        Permission::create(['name' => 'Modulo Asistencias'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Registrar Asistencias'])->syncRoles([$super_admin]);


         //---- PERMISOS BACKUPS -------------

        Permission::create(['name' => 'Modulo Backups'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Crear Backups'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Descargar Backups'])->syncRoles([$super_admin]);
        Permission::create(['name' => 'Eliminar Backups'])->syncRoles([$super_admin]);

    }
}
