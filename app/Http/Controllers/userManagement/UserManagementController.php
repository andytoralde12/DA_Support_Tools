<?php

namespace App\Http\Controllers\userManagement;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->where('id', '!=', auth()->id())
            ->with('roles')
            ->when(request('search'), function($query, $search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            })
        ->paginate(10);
        return view('userManagement.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => [
                'required',
                'email:rfc',
                'unique:users,email',
                'regex:/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/',
            ],
            'role' => 'required|exists:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id'
        ], [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'email.regex' => 'Email must include a valid domain extension (e.g. .com, .ph).',
        ]);

        $user = User::create([
            'email' => $validated['email'],
            'name' => $validated['email'], 
            'password' => null, 
        ]);

        $user->assignRole($validated['role']);

        if (!empty($validated['permissions'])) {
            $permissions = \Spatie\Permission\Models\Permission::whereIn('id', $validated['permissions'])->get();
            $user->givePermissionTo($permissions);
        }

        Session::flash('toast', [
            'type' => 'success',
            'message' => 'User created successfully! They can sign in with Google.',
        ]);
        return redirect()->route('users.index');
    }

    public function update(Request $request, User $user)
    {
        try {
            $validated = $request->validate([
                // 'name' => 'required|string|max:255',
                // 'email' => 'required|email|max:255|unique:users,email,' . $user->id,
                'role_name' => 'required|string|exists:roles,name',
            ]);

            // $user->name = $validated['name'];
            // $user->email = $validated['email'];
            // $user->save();

            $user->syncRoles([$validated['role_name']]);
            Session::flash('toast', [
                'type' => 'success', 
                'message' => 'User updated successfully!'
            ]);
            return redirect()->route('users.index');

        } catch (ValidationException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors())
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Validation failed. Please check your input.'
            ]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Failed to update user: ' . $e->getMessage()
            ]);
        }
    }

    public function destroy(User $user)
    {
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            Session::flash('toast', [
                'type' => 'error', 
                'message' => 'You cannot delete yourself!'
            ]);
            return redirect()->route('users.index');
        }

        $user->delete();
        Session::flash('toast', [
            'type' => 'success', 
            'message' => 'User deleted successfully!'
        ]);
        return redirect()->route('users.index');
    }
    
    public function search(Request $request)
    {
        $search = $request->get('search');
        
        $users = User::query()
            ->where('id', '!=', auth()->id())
            ->with('roles')
            ->when(request('search'), function($query, $search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->get();
        
        // Build the HTML directly
        $html = '';
        
        if ($users->count() > 0) {
            foreach ($users as $user) {
                $rolesHtml = '';
                if ($user->roles->count() > 0) {
                    foreach ($user->roles as $role) {
                        $rolesHtml .= '<span class="inline-flex items-center gap-x-1.5 py-1 px-2 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800/30 dark:text-green-500">' . ucfirst($role->role_description) . '</span>';
                    }
                } else {
                    $rolesHtml = '<span class="text-gray-400 text-sm">No roles</span>';
                }
                
                $editModalComponent = Blade::render(
                    '<x-role-management.edit-action :role="$role" />',
                    ['role' => $role]
                );
                
                $viewComponent = Blade::render(
                    '<x-user-management.view-action :user="$user" />',
                    ['user' => $user]
                );
                
                try {
                    $deleteComponent = view('components.delete-action', [
                        'id' => $user->id,
                        'route' => route('users.destroy', $user->id),
                        'title' => 'Delete User',
                        'message' => 'Are you sure you want to delete user <strong>' . e($user->name) . '</strong>?<br>This action cannot be undone.'
                    ])->render();
                } catch (\Exception $e) {
                    $deleteComponent = '<button class="text-red-600">Delete</button>';
                }
            
                $html .= '<tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">
                        ' . e($user->name) . '
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                        ' . e($user->email) . '
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                        ' . $rolesHtml . '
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
                    No users found matching "' . e($search) . '"
                </td>
            </tr>';
        }
        
        return response($html);
    }
}
