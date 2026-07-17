<div>
    <button 
        type="button"
        data-hs-overlay="#create-role-modal"
        class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-600 text-white hover:bg-green-700 focus:outline-none cursor-pointer">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Create Role
    </button>

    <div id="create-role-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1">
        <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
            <div class="flex flex-col bg-white shadow-sm rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
                <div class="flex justify-between items-center py-3 px-4 shadow-sm dark:border-neutral-700">
                    <h3 class="font-bold text-gray-800 dark:text-white">Create New Role</h3>
                    <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#create-role-modal" onclick="resetCreateRoleForm()">
                        <span class="sr-only">Close</span>
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18"></path>
                            <path d="m6 6 12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="p-4 overflow-y-auto">
                    <form id="create-role-form" novalidate>
                        @csrf

                        <div class="mb-4">
                            <label for="create-role-name" class="block text-sm font-medium mb-2 dark:text-white text-left">Role Name</label>
                            <input 
                                type="text" 
                                id="create-role-name" 
                                name="name"
                                class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-2 focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" 
                                oninput="checkCreateRoleFormChanges()"
                                required>
                                <p id="name-error" class="text-sm text-red-600 mt-1 hidden text-left"></p>
                        </div>

                        <div class="mb-4">
                            <label for="create-role-description" class="block text-sm font-medium mb-2 dark:text-white text-left">Description</label>
                            <input 
                                type="text" 
                                id="create-role-description" 
                                name="role_description" 
                                class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-2 focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" 
                                oninput="checkCreateRoleFormChanges()"
                                required>
                            <p id="role-description-error" class="text-sm text-red-600 mt-1 hidden text-left"></p>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 dark:text-white text-left">Permissions</label>
                            @php
                                $allPermissions = \Spatie\Permission\Models\Permission::all();
                            @endphp
                            <div class="space-y-2 max-h-60 overflow-y-auto p-2 border border-gray-200 rounded-lg dark:border-neutral-700 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                                @forelse($allPermissions as $permission)
                                    <div class="flex items-center">
                                        <input 
                                            type="checkbox" 
                                            id="create-permission-{{ $permission->id }}" 
                                            name="permissions[]" 
                                            value="{{ $permission->id }}"
                                            class="create-permission-checkbox shrink-0 border-gray-200 rounded text-green-600 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-green-500 dark:checked:border-green-500 dark:focus:ring-offset-gray-800"
                                            onchange="checkCreateRoleFormChanges()">
                                        <label for="create-permission-{{ $permission->id }}" class="text-sm text-gray-800 ms-3 dark:text-neutral-400 uppercase">
                                            {{ $permission->name }}
                                        </label>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-500 dark:text-neutral-400">No permissions available</p>
                                @endforelse
                            </div>
                            <p id="permissions-error" class="text-sm text-red-600 mt-1 hidden text-left"></p>
                        </div>

                        <div class="flex justify-end items-center gap-x-2 mt-4">
                            <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#create-role-modal" onclick="resetCreateRoleForm()">
                                Cancel
                            </button>
                            <button 
                                type="submit" 
                                id="create-role-button"
                                class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-600 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none"
                                disabled>
                                Create Role
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function checkCreateRoleFormChanges() {
            const nameInput = document.getElementById('create-role-name');
            const descriptionInput = document.getElementById('create-role-description');
            const permissionCheckboxes = document.querySelectorAll('.create-permission-checkbox');
            const createButton = document.getElementById('create-role-button');
            
            // Check if both required fields have values
            const nameHasValue = nameInput && nameInput.value.trim() !== '';
            const descriptionHasValue = descriptionInput && descriptionInput.value.trim() !== '';
            const hasPermissionSelected = Array.from(permissionCheckboxes).some(checkbox => checkbox.checked);
            
            const hasRequiredFields = nameHasValue && descriptionHasValue && hasPermissionSelected;
            
            if (createButton) {
                createButton.disabled = !hasRequiredFields;
            }
        }

        function resetCreateRoleForm() {
            const form = document.getElementById('create-role-form');
            const nameInput = document.getElementById('create-role-name');
            const descriptionInput = document.getElementById('create-role-description');
            const nameError = document.getElementById('name-error');
            const roleDescriptionError = document.getElementById('role-description-error');
            const permissionsError = document.getElementById('permissions-error');
            
            if (form) {
                // Reset the form
                form.reset();
                
                // Clear errors
                if (nameError) {
                    nameError.classList.add('hidden');
                    nameError.textContent = '';
                }
                if (nameInput) {
                    nameInput.classList.remove('border-red-500');
                }
                
                if (roleDescriptionError) {
                    roleDescriptionError.classList.add('hidden');
                    roleDescriptionError.textContent = '';
                }
                if (descriptionInput) {
                    descriptionInput.classList.remove('border-red-500');
                }
                
                if (permissionsError) {
                    permissionsError.classList.add('hidden');
                    permissionsError.textContent = '';
                }
                
                // Disable create button
                checkCreateRoleFormChanges();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('create-role-form');
            const modal = document.getElementById('create-role-modal');
            
            // Handle form submission with AJAX
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(form);
                    const createButton = document.getElementById('create-role-button');
                    const nameError = document.getElementById('name-error');
                    const roleDescriptionError = document.getElementById('role-description-error');
                    const permissionsError = document.getElementById('permissions-error');
                    const nameInput = document.getElementById('create-role-name');
                    const descriptionInput = document.getElementById('create-role-description');
                    
                    // Clear previous errors
                    nameError.classList.add('hidden');
                    nameError.textContent = '';
                    nameInput.classList.remove('border-red-500');
                    
                    roleDescriptionError.classList.add('hidden');
                    roleDescriptionError.textContent = '';
                    descriptionInput.classList.remove('border-red-500');
                    
                    permissionsError.classList.add('hidden');
                    permissionsError.textContent = '';
                    
                    // Disable button during submission
                    createButton.disabled = true;
                    createButton.innerHTML = '<span class="animate-spin inline-block size-4 border-[2px] border-current border-t-transparent text-white rounded-full mr-2"></span>Creating...';
                    
                    $.ajax({
                        url: "{{ route('roles.store') }}",
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            // Close modal
                            window.HSOverlay.close(modal);
                            
                            // Reload the page to show updated data
                            window.dispatchEvent(new CustomEvent('show-toast', {
                                detail: { type: 'success', message: 'Role created successfully!' }
                            }));

                            setTimeout(() => location.reload(), 1500);
                        },
                        error: function(xhr) {
                            // Re-enable button
                            createButton.disabled = false;
                            createButton.innerHTML = 'Create Role';
                            
                            if (xhr.status === 422) {
                                // Validation errors
                                const errors = xhr.responseJSON.errors;
                                
                                // Display field-specific errors
                                if (errors.name) {
                                    nameError.textContent = errors.name[0];
                                    nameError.classList.remove('hidden');
                                    nameInput.classList.add('border-red-500');
                                }
                                
                                if (errors.role_description) {
                                    roleDescriptionError.textContent = errors.role_description[0];
                                    roleDescriptionError.classList.remove('hidden');
                                    descriptionInput.classList.add('border-red-500');
                                }
                                
                                if (errors.permissions) {
                                    permissionsError.textContent = errors.permissions[0];
                                    permissionsError.classList.remove('hidden');
                                }
                            } else {
                                // Other errors
                                nameError.textContent = 'An error occurred. Please try again.';
                                nameError.classList.remove('hidden');
                                nameInput.classList.add('border-red-500');
                            }
                        }
                    });
                });
            }
            
            // Reset form when modal is closed
            if (modal) {
                modal.addEventListener('close.hs.overlay', function() {
                    resetCreateRoleForm();
                });
                
                // Initial check
                checkCreateRoleFormChanges();
            }
        });
    </script>
</div>