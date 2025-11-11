<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\DB;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('TRUNCATE TABLE roles, permissions RESTART IDENTITY CASCADE;');
        // 1. Resetear roles y permisos cacheados
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ----------------------------------------------------
        // 2. DEFINIR PERMISOS
        // (Usa la sintaxis 'modulo.accion', es una buena práctica)
        // ----------------------------------------------------

        /* Módulo de Gestión de Animales
        Permission::create(['name' => 'animales.ver']);
        Permission::create(['name' => 'animales.crear']);
        Permission::create(['name' => 'animales.editar']);
        Permission::create(['name' => 'animales.eliminar']);*/

        /* Módulo de Salud y Veterinaria
        Permission::create(['name' => 'salud.ver_historial']);
        Permission::create(['name' => 'salud.crear_consulta']);
        Permission::create(['name' => 'salud.gestionar_tratamientos']); // Permiso más avanzado */

        // Módulo de Crianza y Reproducción
        Permission::create(['name' => 'crianza.ver']);
        Permission::create(['name' => 'crianza.crear']);
        Permission::create(['name' => 'crianza.editar']);
        Permission::create(['name' => 'crianza.eliminar']);
        //Modulo de laboratorio
        Permission::create(['name' => 'laboratorio.ver']);
        Permission::create(['name' => 'laboratorio.crear']);
        Permission::create(['name' => 'laboratorio.editar']);
        Permission::create(['name' => 'laboratorio.eliminar']);
        //Modulo de nutrición
        Permission::create(['name' => 'nutricion.ver']);
        Permission::create(['name' => 'nutricion.crear']);
        Permission::create(['name' => 'nutricion.editar']);
        Permission::create(['name' => 'nutricion.eliminar']);
        //Modulo de traslados
        Permission::create(['name' => 'traslados.ver']);
        Permission::create(['name' => 'traslados.crear']);
        Permission::create(['name' => 'traslados.editar']);
        Permission::create(['name' => 'traslados.eliminar']);

        // Módulo de Administración (Usuarios y Roles)
        Permission::create(['name' => 'admin.gestionar_usuarios']);
        Permission::create(['name' => 'admin.gestionar_roles']);

        // ----------------------------------------------------
        // 3. DEFINIR ROLES Y ASIGNAR PERMISOS
        // ----------------------------------------------------

        //Jefe de Veterinaria
        $roleJefeVet = Role::create(['name' => 'Jefe de Veterinaria']);
        $roleJefeVet->givePermissionTo([
            'crianza.ver',
            'crianza.crear',
            'crianza.editar',
            'crianza.eliminar',
            'laboratorio.crear',
            'laboratorio.editar',
            'nutricion.ver',
            'nutricion.crear',
            'nutricion.editar',
            'nutricion.eliminar',
            'traslados.ver',
            'traslados.crear',
            'traslados.editar',
            'traslados.eliminar',
        ]);

        //Cuidador
        $roleCuidador = Role::create(['name' => 'Cuidador']);
        $roleCuidador->givePermissionTo([
            'crianza.ver',
            'crianza.crear',
            'crianza.editar',
            'nutricion.ver',
            'nutricion.crear',
            'nutricion.editar',
            'traslados.ver',
            'traslados.crear',
            'traslados.editar',
        ]);

        // --- Rol: Administrador (Super Admin) --- posible combinacion con Administrador normal
        $roleAdmin = Role::create(['name' => 'Administrador']);
        // Un Administrador puede hacer TODO
        $roleAdmin->givePermissionTo(Permission::all());

        $roleZoo = Role::create(['name' => 'Zootecnista']);
        $roleZoo->givePermissionTo([
            //agregar lista de permisos
            'crianza.ver',
            'crianza.crear',
            'crianza.editar',
            'crianza.eliminar',
            'nutricion.ver',
            'laboratorio.ver',
            'laboratorio.crear',
            'laboratorio.editar',
            'traslados.ver',
        ]);

        $roleEncNutri = Role::create(['name' => 'Encargado de nutricion']);
        $roleEncNutri->givePermissionTo([
            //agregar lista de permisos
            'nutricion.ver',
            'nutricion.crear',
            'nutricion.editar',
            'nutricion.eliminar',
        ]);

        $roleTecLab = Role::create(['name' => 'Tecnico de laboratorio']);
        $roleTecLab->givePermissionTo([
            //agregar lista de permisos
            'laboratorio.ver',
            'laboratorio.crear',
            'laboratorio.editar',
            'laboratorio.eliminar',
        ]);

        $roleEncTras = Role::create(['name' => 'Encargado de traslados']);
        $roleEncTras->givePermissionTo([
            //agregar lista de permisos
            'traslados.ver',
            'traslados.crear',
            'traslados.editar',
            'traslados.eliminar',  
        ]);

        $roleBio = Role::create(['name' => 'Biologo']);
        $roleBio->givePermissionTo([
            //agregar lista de permisos
            'crianza.ver',
            'crianza.crear',
            'crianza.editar',
            'crianza.eliminar',
            'laboratorio.ver',
            'laboratorio.crear',
            'laboratorio.editar',
            'traslados.ver',
        ]);

        /*$roleRecep = Role::create(['name' => 'Recepcionista']);
        $roleRecep->givePermissionTo([
            //agregar lista de permisos
        ]);*/

        /*$roleAudit = Role::create(['name' => 'Auditor']);
        $roleAudit->givePermissionTo([
            //agregar lista de permisos
        ]);*/

        $roleDirGen = Role::create(['name' => 'Director General']);
        $roleDirGen->givePermissionTo([
            //agregar lista de permisos
            'crianza.ver',
            'nutricion.ver',
            'laboratorio.ver',
            'traslados.ver',
        ]);

        /*$roleFinanz = Role::create(['name' => 'Finanzas']);
        $roleFinanz->givePermissionTo([
            //agregar lista de permisos
        ]);*/

        $roleSupCuid = Role::create(['name' => 'Supervisor de cuidadores']);
        $roleSupCuid->givePermissionTo([
            //agregar lista de permisos
            'crianza.ver',
            'crianza.crear',
            'crianza.editar',
            'nutricion.ver',
            'traslados.ver',
            'traslados.crear',
            'traslados.editar',
        ]);

        /*$roleAlmac = Role::create(['name' => 'Almacenista']);
        $roleAlmac->givePermissionTo([
            //agregar lista de permisos
        ]);*/

        /*$roleEncMtto = Role::create(['name' => 'Encargado de mantenimiento']);
        $roleEncMtto->givePermissionTo([
            //agregar lista de permisos
        ]);*/
    }
}