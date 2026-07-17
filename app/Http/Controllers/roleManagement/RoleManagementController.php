<?php

namespace App\Http\Controllers\roleManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleManagementController extends Controller
{
    public function index()
    {
        $roles = Role::paginate(15);
        return view('roleManagement.index', compact('roles'));
    }

    public function store(Request $request)
    {
        
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:roles,name',
                'role_description' => 'required|string|max:255|unique:roles,role_description',
                'permissions' => 'required|array|min:1',
                'permissions.*' => 'exists:permissions,id',
            ], [
                'name.required' => 'Role name is required.',
                'name.unique' => 'This role already exists. Please use a different name.',
                'name.max' => 'Role name cannot exceed 255 characters.',
                'role_description.required' => 'Role description is required.',
                'role_description.unique' => 'This role description already exists. Please use a different description.',
                'role_description.max' => 'Role description cannot exceed 255 characters.',
                'persmissions.required' => 'At least one permission must be selected.',
            ]);

            $role = Role::create([
                'name' => $validated['name'],
                'role_description' => $validated['role_description'],
            ]);

            // Assign permissions
            if (!empty($validated['permissions'])) {
                $permissionNames = Permission::whereIn('id', $validated['permissions'])
                    ->pluck('name')
                    ->toArray();

                $role->givePermissionTo($permissionNames);
            }

            // Session::flash('toast', [
            //     'type' => 'success',
            //     'message' => 'Role created successfully!',
            // ]);

            return redirect()->route('roles.index');
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
                'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
                'role_description' => 'required|string|max:255|unique:roles,role_description,' . $role->id,
                'permissions' => 'required|array|min:1',
                'permissions.*' => 'exists:permissions,id',
        ], [
                'name.required' => 'Role name is required.',
                'name.max' => 'Role name cannot exceed 255 characters.',
                'role_description.required' => 'Role description is required.',
                'role_description.max' => 'Role description cannot exceed 255 characters.',
                'persmissions.required' => 'At least one permission must be selected.',
        ]);
        
        $role->update([
            'name' => $validated['name'],
            'role_description' => $validated['role_description']
        ]);
        
        if (isset($validated['permissions'])) {
            $permissionNames = Permission::whereIn('id', $validated['permissions'])->pluck('name');
            $role->syncPermissions($permissionNames);
        } else {
            $role->syncPermissions([]);
        }
        
        Session::flash('toast', [
            'type' => 'success', 
            'message' => 'Role updated successfully!'
        ]);
        return redirect()->route('roles.index');
    }

    public function destroy(Role $role)
    {
        $role->delete();
        Session::flash('toast', [
            'type' => 'success', 
            'message' => 'Role deleted successfully!'
        ]);
        return redirect()->route('roles.index');
    }

    public function search(Request $request)
    {
        $search = $request->get('search');
        
        $roles = Role::query()
            ->with('permissions')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                            ->orWhere('role_description', 'like', "%{$search}%");
            })
            ->get();
        
        $html = '';
        
        if ($roles->count() > 0) {
            foreach ($roles as $role) {
                $permissions = $role->permissions->pluck('name')->join(', ');

                $editModalComponent = Blade::render(
                    '<x-role-management.edit-action :role="$role" />',
                    ['role' => $role]
                );

                $viewComponent = Blade::render(
                    '<x-role-management.view-action :role="$role" />',
                    ['role' => $role]
                );
                
                try {
                    $deleteComponent = view('components.delete-action', [
                        'id' => $role->id,
                        'route' => route('roles.destroy', $role->id),
                        'title' => 'Delete Role',
                        'message' => 'Are you sure you want to delete role <strong>' . e($role->role_description) . '</strong>?<br>This action cannot be undone.'
                    ])->render();
                } catch (\Exception $e) {
                    $deleteComponent = '<button class="text-red-600">Delete</button>';
                }
                
                $html .= '<tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200 uppercase">
                        ' . e($role->name) . '
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                        ' . e($role->role_description ?? 'N/A') . '
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                        ' . e($permissions) . '
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                        <div class="flex justify-end gap-2">
                            ' . $viewComponent . '
                            ' . $editModalComponent . '
                            ' . $deleteComponent . '
                        </div>
                    </td>
                </tr>';
            }
        } else {
            $html = '<tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                    No roles found matching "' . e($search) . '"
                </td>
            </tr>';
        }
        
        return response($html);
    }
}
