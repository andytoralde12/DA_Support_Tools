@props(['user'])

<button 
    type="button"
    data-hs-overlay="#edit-user-modal-{{ $user->id }}"
    class="text-green-600 hover:text-green-800">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
    </svg>
</button>

<div id="edit-user-modal-{{ $user->id }}" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white shadow-sm rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
            <div class="flex justify-between items-center py-3 px-4 shadow-sm dark:border-neutral-700">
                <h3 class="font-bold text-gray-800 dark:text-white">Edit User</h3>
                <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#edit-user-modal-{{ $user->id }}" onclick="resetForm{{ $user->id }}()">
                    <span class="sr-only">Close</span>
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="p-4 overflow-y-auto">
                <form id="edit-user-form-{{ $user->id }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="edit-name-{{ $user->id }}" class="block text-sm font-medium mb-2 dark:text-white text-left">Name</label>
                        <input 
                            type="text" 
                            id="edit-name-{{ $user->id }}" 
                            name="name"
                            pattern="[A-Za-z\s]+" 
                            value="{{ $user->name }}" 
                            class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" 
                            data-original-value="{{ $user->name }}"
                            oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, ''); checkFormChanges{{ $user->id }}();"
                            required
                            disabled>
                        <p id="name-error-{{ $user->id }}" class="text-xs text-red-600 mt-1 hidden text-left"></p>
                    </div>

                    <div class="mb-4">
                        <label for="edit-email-{{ $user->id }}" class="block text-sm font-medium mb-2 dark:text-white text-left">Email</label>
                        <input 
                            type="email" 
                            id="edit-email-{{ $user->id }}" 
                            name="email" 
                            value="{{ $user->email }}" 
                            class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" 
                            data-original-value="{{ $user->email }}"
                            oninput="checkFormChanges{{ $user->id }}()"
                            required
                            disabled>
                        <p id="email-error-{{ $user->id }}" class="text-xs text-red-600 mt-1 hidden text-left"></p>
                    </div>

                    <div class="mb-4">
                        <label for="edit-role-{{ $user->id }}" class="block text-sm font-medium mb-2 dark:text-white text-left">Role</label>
                        <select 
                            id="edit-role-{{ $user->id }}" 
                            name="role_name" 
                            class="py-3 px-4 pe-9 block w-full border border-gray-200 rounded-lg text-sm uppercase focus:outline-none focus:border-2 focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" 
                            data-original-value="{{ $user->roles->first()->name ?? '' }}"
                            onchange="checkFormChanges{{ $user->id }}()"
                            required>
                            <option value="">Select a role</option>
                            @php
                                $currentRole = $user->roles->first();
                                $currentRoleName = $currentRole ? $currentRole->name : '';
                                $allRoles = \Spatie\Permission\Models\Role::all();
                            @endphp
                            @foreach($allRoles as $role)
                                <option value="{{ $role->name }}" {{ $currentRoleName == $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        <p id="role-error-{{ $user->id }}" class="text-xs text-red-600 mt-1 hidden text-left"></p>
                    </div>

                    <div class="flex justify-end items-center gap-x-2 mt-4">
                        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#edit-user-modal-{{ $user->id }}" onclick="resetForm{{ $user->id }}()">
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            id="save-button-{{ $user->id }}"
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
    function checkFormChanges{{ $user->id }}() {
        const nameInput = document.getElementById('edit-name-{{ $user->id }}');
        const emailInput = document.getElementById('edit-email-{{ $user->id }}');
        const roleSelect = document.getElementById('edit-role-{{ $user->id }}');
        const saveButton = document.getElementById('save-button-{{ $user->id }}');
        
        const nameChanged = nameInput.value !== nameInput.dataset.originalValue;
        const emailChanged = emailInput.value !== emailInput.dataset.originalValue;
        const roleChanged = roleSelect.value !== roleSelect.dataset.originalValue;
        const roleHasValue = roleSelect.value !== "";
        
        const hasChanges = nameChanged || emailChanged || roleChanged;
        
        saveButton.disabled = !hasChanges || !roleHasValue;
    }

    function resetForm{{ $user->id }}() {
        const nameInput = document.getElementById('edit-name-{{ $user->id }}');
        const emailInput = document.getElementById('edit-email-{{ $user->id }}');
        const roleSelect = document.getElementById('edit-role-{{ $user->id }}');
        const nameError = document.getElementById('name-error-{{ $user->id }}');
        const emailError = document.getElementById('email-error-{{ $user->id }}');
        const roleError = document.getElementById('role-error-{{ $user->id }}');

        nameInput.value = nameInput.dataset.originalValue;
        emailInput.value = emailInput.dataset.originalValue;
        roleSelect.value = roleSelect.dataset.originalValue;

        [nameError, emailError, roleError].forEach(el => {
            el.classList.add('hidden');
            el.textContent = '';
        });
        nameInput.classList.remove('border-red-500');
        emailInput.classList.remove('border-red-500');
        roleSelect.classList.remove('border-red-500');

        checkFormChanges{{ $user->id }}();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('edit-user-form-{{ $user->id }}');
        const modal = document.getElementById('edit-user-modal-{{ $user->id }}');

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(form);
            const saveButton = document.getElementById('save-button-{{ $user->id }}');
            const nameInput = document.getElementById('edit-name-{{ $user->id }}');
            const emailInput = document.getElementById('edit-email-{{ $user->id }}');
            const roleSelect = document.getElementById('edit-role-{{ $user->id }}');
            const nameError = document.getElementById('name-error-{{ $user->id }}');
            const emailError = document.getElementById('email-error-{{ $user->id }}');
            const roleError = document.getElementById('role-error-{{ $user->id }}');

            // Clear previous errors
            [nameError, emailError, roleError].forEach(el => {
                el.classList.add('hidden');
                el.textContent = '';
            });
            nameInput.classList.remove('border-red-500');
            emailInput.classList.remove('border-red-500');
            roleSelect.classList.remove('border-red-500');

            // Loading state
            saveButton.disabled = true;
            saveButton.innerHTML = '<span class="animate-spin inline-block size-4 border-[2px] border-current border-t-transparent text-white rounded-full mr-2"></span>Saving...';

            $.ajax({
                url: "{{ route('users.update', $user->id) }}",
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
                        detail: { type: 'success', message: 'User updated successfully!' }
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
                        if (errors.email) {
                            emailError.textContent = errors.email[0];
                            emailError.classList.remove('hidden');
                            emailInput.classList.add('border-red-500');
                        }
                        if (errors.role_name) {
                            roleError.textContent = errors.role_name[0];
                            roleError.classList.remove('hidden');
                            roleSelect.classList.add('border-red-500');
                        }
                    } else {
                        nameError.textContent = 'An error occurred. Please try again.';
                        nameError.classList.remove('hidden');
                        nameInput.classList.add('border-red-500');
                    }
                }
            });
        });

        modal.addEventListener('close.hs.overlay', function() {
            resetForm{{ $user->id }}();
        });

        checkFormChanges{{ $user->id }}();
    });
</script>