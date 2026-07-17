@props(['role'])

<button 
    type="button"
    data-hs-overlay="#edit-role-modal-{{ $role->id }}"
    class="text-green-600 hover:text-green-800">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
    </svg>
</button>

<div id="edit-role-modal-{{ $role->id }}" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white shadow-sm rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
            <div class="flex justify-between items-center py-3 px-4 shadow-sm dark:border-neutral-700">
                <h3 class="font-bold text-gray-800 dark:text-white">Edit Role</h3>
                <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#edit-role-modal-{{ $role->id }}" onclick="resetRoleForm{{ $role->id }}()">
                    <span class="sr-only">Close</span>
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="p-4 overflow-y-auto">
                <form id="edit-role-form-{{ $role->id }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="edit-role-name-{{ $role->id }}" class="block text-sm font-medium mb-2 dark:text-white text-left">Role Name</label>
                        <input 
                            type="text" 
                            id="edit-role-name-{{ $role->id }}" 
                            name="name"
                            value="{{ $role->name }}" 
                            class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" 
                            data-original-value="{{ $role->name }}"
                            oninput="checkRoleFormChanges{{ $role->id }}();"
                            required>
                        <p id="name-error-{{ $role->id }}" class="text-sm text-red-600 mt-1 hidden text-left"></p>
                    </div>

                    <div class="mb-4">
                        <label for="edit-role-description-{{ $role->id }}" class="block text-sm font-medium mb-2 dark:text-white text-left">Description</label>
                        <input 
                            type="text" 
                            id="edit-role-description-{{ $role->id }}" 
                            name="role_description" 
                            value="{{ $role->role_description }}" 
                            class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" 
                            data-original-value="{{ $role->role_description }}"
                            oninput="checkRoleFormChanges{{ $role->id }}()"
                            required>
                        <p id="description-error-{{ $role->id }}" class="text-sm text-red-600 mt-1 hidden text-left"></p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2 dark:text-white text-left">Permissions</label>
                        @php
                            $allPermissions = \Spatie\Permission\Models\Permission::all();
                            $rolePermissionIds = $role->permissions->pluck('id')->toArray();
                            $originalPermissions = json_encode($rolePermissionIds);
                        @endphp
                        <div class="space-y-2 max-h-60 overflow-y-auto p-2 border border-gray-200 rounded-lg dark:border-neutral-700 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            @forelse($allPermissions as $permission)
                                <div class="flex items-center">
                                    <input 
                                        type="checkbox" 
                                        id="permission-{{ $role->id }}-{{ $permission->id }}" 
                                        name="permissions[]" 
                                        value="{{ $permission->id }}"
                                        class="permission-checkbox-{{ $role->id }} shrink-0 border-gray-200 rounded text-green-600 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-green-500 dark:checked:border-green-500 dark:focus:ring-offset-gray-800"
                                        {{ in_array($permission->id, $rolePermissionIds) ? 'checked' : '' }}
                                        data-permission-id="{{ $permission->id }}"
                                        onchange="checkRoleFormChanges{{ $role->id }}()">
                                    <label for="permission-{{ $role->id }}-{{ $permission->id }}" class="text-sm text-gray-800 ms-3 dark:text-neutral-400">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-neutral-400">No permissions available</p>
                            @endforelse
                        </div>
                        <p id="permissions-error-{{ $role->id }}" class="text-sm text-red-600 mt-1 hidden text-left"></p>
                        <input type="hidden" id="original-permissions-{{ $role->id }}" value="{{ $originalPermissions }}">
                    </div>

                    <div class="flex justify-end items-center gap-x-2 mt-4">
                        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#edit-role-modal-{{ $role->id }}" onclick="resetRoleForm{{ $role->id }}()">
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            id="save-role-button-{{ $role->id }}"
                            class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-600 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none"
                            disabled>
                            Save changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function checkRoleFormChanges{{ $role->id }}() {
        const nameInput = document.getElementById('edit-role-name-{{ $role->id }}');
        const descriptionInput = document.getElementById('edit-role-description-{{ $role->id }}');
        const saveButton = document.getElementById('save-role-button-{{ $role->id }}');
        
        const nameChanged = nameInput.value !== nameInput.dataset.originalValue;
        const descriptionChanged = descriptionInput.value !== descriptionInput.dataset.originalValue;
        
        const originalPermissions = JSON.parse(document.getElementById('original-permissions-{{ $role->id }}').value);
        const checkboxes = document.querySelectorAll('.permission-checkbox-{{ $role->id }}:checked');
        const currentPermissions = Array.from(checkboxes).map(cb => parseInt(cb.dataset.permissionId));
        
        const originalSorted = [...originalPermissions].sort((a, b) => a - b);
        const currentSorted = [...currentPermissions].sort((a, b) => a - b);
        
        const permissionsChanged = JSON.stringify(originalSorted) !== JSON.stringify(currentSorted);
        const hasChanges = nameChanged || descriptionChanged || permissionsChanged;
        
        saveButton.disabled = !hasChanges;
    }

    function resetRoleForm{{ $role->id }}() {
        const nameInput = document.getElementById('edit-role-name-{{ $role->id }}');
        const descriptionInput = document.getElementById('edit-role-description-{{ $role->id }}');
        const nameError = document.getElementById('name-error-{{ $role->id }}');
        const descriptionError = document.getElementById('description-error-{{ $role->id }}');
        const permissionsError = document.getElementById('permissions-error-{{ $role->id }}');

        // Reset text inputs
        nameInput.value = nameInput.dataset.originalValue;
        descriptionInput.value = descriptionInput.dataset.originalValue;

        // Clear errors
        [nameError, descriptionError, permissionsError].forEach(el => {
            el.classList.add('hidden');
            el.textContent = '';
        });
        nameInput.classList.remove('border-red-500');
        descriptionInput.classList.remove('border-red-500');

        // Reset permissions
        const originalPermissions = JSON.parse(document.getElementById('original-permissions-{{ $role->id }}').value);
        document.querySelectorAll('.permission-checkbox-{{ $role->id }}').forEach(checkbox => {
            checkbox.checked = originalPermissions.includes(parseInt(checkbox.dataset.permissionId));
        });

        checkRoleFormChanges{{ $role->id }}();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('edit-role-form-{{ $role->id }}');
        const modal = document.getElementById('edit-role-modal-{{ $role->id }}');

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(form);
            const saveButton = document.getElementById('save-role-button-{{ $role->id }}');
            const nameInput = document.getElementById('edit-role-name-{{ $role->id }}');
            const descriptionInput = document.getElementById('edit-role-description-{{ $role->id }}');
            const nameError = document.getElementById('name-error-{{ $role->id }}');
            const descriptionError = document.getElementById('description-error-{{ $role->id }}');
            const permissionsError = document.getElementById('permissions-error-{{ $role->id }}');

            // Clear previous errors
            [nameError, descriptionError, permissionsError].forEach(el => {
                el.classList.add('hidden');
                el.textContent = '';
            });
            nameInput.classList.remove('border-red-500');
            descriptionInput.classList.remove('border-red-500');

            // Loading state
            saveButton.disabled = true;
            saveButton.innerHTML = '<span class="animate-spin inline-block size-4 border-[2px] border-current border-t-transparent text-white rounded-full mr-2"></span>Saving...';

            $.ajax({
                url: "{{ route('roles.update', $role->id) }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    window.HSOverlay.close(modal);
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { type: 'success', message: 'Role updated successfully!' }
                    }));
                    setTimeout(() => location.reload(), 1500);
                },
                error: function(xhr) {
                    saveButton.disabled = false;
                    saveButton.innerHTML = 'Save changes';

                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;

                        if (errors.name) {
                            nameError.textContent = errors.name[0];
                            nameError.classList.remove('hidden');
                            nameInput.classList.add('border-red-500');
                        }
                        if (errors.role_description) {
                            descriptionError.textContent = errors.role_description[0];
                            descriptionError.classList.remove('hidden');
                            descriptionInput.classList.add('border-red-500');
                        }
                        if (errors.permissions) {
                            permissionsError.textContent = errors.permissions[0];
                            permissionsError.classList.remove('hidden');
                        }
                    } else {
                        nameError.textContent = 'An error occurred. Please try again.';
                        nameError.classList.remove('hidden');
                    }
                }
            });
        });

        if (modal) {
            modal.addEventListener('close.hs.overlay', function() {
                resetRoleForm{{ $role->id }}();
            });

            checkRoleFormChanges{{ $role->id }}();
        }
    });
</script>