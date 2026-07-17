<?php

namespace App\Http\Controllers\permissionManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Models\Permission;

use function Laravel\Prompts\error;

class PermissionManagementController extends Controller
{
    public function index()
    {
        $permissions = Permission::paginate(10);    
        return view('permissionManagement.index', compact('permissions'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
        ], [
            'name.required' => 'Permission name is required.',
            'name.unique' => 'This permission already exists. Please use a different name.',
            'name.max' => 'Permission name cannot exceed 255 characters.',
        ]);

        Permission::create([
            'name' => $validated['name']
        ]);

        // Session::flash('toast', [
        //     'type' => 'success',
        //     'message' => 'Permission created successfully!',
        // ]);

        return redirect()->route('permissions.index');
    }
    public function update(Request $request, Permission $permission)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $permission->id
        ]);

        $permission->update([
            'name' => $validated['name'],
        ]);

        return redirect()->route('permissions.index');
    }
    public function destroy(Permission $permission)
    {
        try {

            $permission->delete();
            Session::flash('toast', [
                'type' => 'success', 
                'message' => 'Permission deleted successfully!'
            ]); 

            return redirect()->route('permissions.index');

        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            Session::flash('toast', [
                'type' => 'error', 
                'message' => $errorMessage
            ]);
            
            return redirect()->route('permissions.index');
        }
    }
    public function search(Request $request)
    {
        $search = $request->get('search');
        
        $permissions =  Permission::query()
            
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->get();
        
        $html = '';
        
        if ($permissions->count() > 0) {
            foreach ($permissions as $permission) {
                $editModalComponent = Blade::render(
                    '<x-permission-management.edit-action :permission="$permission" />',
                    ['permission' => $permission]
                );

                $viewComponent = Blade::render(
                    '<x-permission-management.view-action :permission="$permission" />',
                    ['permission' => $permission]
                );
                
                try {
                    $deleteComponent = view('components.delete-action', [
                        'id' => $permission->id,
                        'route' => route('permissions.destroy', $permission->id),
                        'title' => 'Delete Permission',
                        'message' => 'Are you sure you want to delete permission <strong>' . e($permission->name) . '</strong>?<br>This action cannot be undone.'
                    ])->render();
                } catch (\Exception $e) {
                    $deleteComponent = '<button class="text-red-600">Delete</button>';
                }
                
                $html .= '<tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200 uppercase">
                        ' . e($permission->name) . '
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
                    No permissions found matching "' . e($search) . '"
                </td>
            </tr>';
        }
        return response($html);
    }
}
