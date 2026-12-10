<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::query()
            ->with(['permissions'])
            ->withCount('users')
            ->orderBy('name')
            ->get();

        $permissions = Permission::query()->orderBy('name')->get();

        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    public function create(): View
    {
        $role = new Role;
        $permissions = Permission::query()->orderBy('name')->get();

        return view('admin.roles.form', compact('role', 'permissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedRole($request);

        DB::transaction(function () use ($validated): void {
            $role = Role::query()->create(collect($validated)->except('permission_ids')->all());
            $role->permissions()->sync($validated['permission_ids'] ?? []);
        });

        return redirect()->route('admin.roles.index')->with('status', 'Rol creado y permisos asignados.');
    }

    public function edit(Role $role): View|RedirectResponse
    {
        if ($role->name === 'admin') {
            return redirect()
                ->route('admin.roles.index')
                ->with('status', 'El rol administrador está protegido y no se puede modificar.');
        }

        $role->load('permissions');
        $permissions = Permission::query()->orderBy('name')->get();

        return view('admin.roles.form', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        if ($role->name === 'admin') {
            return redirect()
                ->route('admin.roles.index')
                ->with('status', 'El rol administrador está protegido y no se puede modificar.');
        }

        $validated = $this->validatedRole($request, $role);

        DB::transaction(function () use ($validated, $role): void {
            $role->update(collect($validated)->except('permission_ids')->all());
            $role->permissions()->sync($validated['permission_ids'] ?? []);
        });

        return redirect()->route('admin.roles.index')->with('status', 'Rol y permisos actualizados.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->name === 'admin') {
            return redirect()
                ->route('admin.roles.index')
                ->with('status', 'El rol administrador no se puede eliminar.');
        }

        if ($role->users()->exists()) {
            return back()->withErrors(['role' => 'No se puede eliminar un rol que está asignado a usuarios.']);
        }

        $role->delete();

        return redirect()->route('admin.roles.index')->with('status', 'Rol eliminado.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedRole(Request $request, ?Role $role = null): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')->ignore($role?->getKey()),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'permission_ids' => ['sometimes', 'array'],
            'permission_ids.*' => ['integer', 'distinct', 'exists:permissions,id'],
        ]);
    }
}
