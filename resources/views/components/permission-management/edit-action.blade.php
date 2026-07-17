@props(['permission'])

<button 
    type="button"
    data-hs-overlay="#edit-permission-modal-{{ $permission->id }}"
    class="text-green-600 hover:text-green-800">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
    </svg>
</button>

<div id="edit-permission-modal-{{ $permission->id }}" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white shadow-sm rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
            <div class="flex justify-between items-center py-3 px-4 shadow-sm dark:border-neutral-700">
                <h3 class="font-bold text-gray-800 dark:text-white">Edit Permission</h3>
                <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#edit-permission-modal-{{ $permission->id }}" onclick="resetPermissionForm{{ $permission->id }}()">
                    <span class="sr-only">Close</span>
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="p-4 overflow-y-auto">
                <form id="edit-permission-form-{{ $permission->id }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="edit-permission-name-{{ $permission->id }}" class="block text-sm font-medium mb-2 dark:text-white text-left">Permission Name</label>
                        <input 
                            type="text" 
                            id="edit-permission-name-{{ $permission->id }}" 
                            name="name"
                            value="{{ $permission->name }}" 
                            class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-2 focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" 
                            data-original-value="{{ $permission->name }}"
                            oninput="checkPermissionFormChanges{{ $permission->id }}();"
                            required>
                        <p id="name-error-{{ $permission->id }}" class="text-sm text-red-600 mt-1 hidden text-left"></p>
                    </div>

                    <div class="flex justify-end items-center gap-x-2 mt-4">
                        <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#edit-permission-modal-{{ $permission->id }}" onclick="resetPermissionForm{{ $permission->id }}()">
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            id="save-permission-button-{{ $permission->id }}"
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
    function checkPermissionFormChanges{{ $permission->id }}() {
        const nameInput = document.getElementById('edit-permission-name-{{ $permission->id }}');
        const saveButton = document.getElementById('save-permission-button-{{ $permission->id }}');
        
        // Check if name has changed
        const nameChanged = nameInput.value.trim() !== nameInput.dataset.originalValue;
        
        // Enable button if there are changes and name is not empty
        saveButton.disabled = !nameChanged || nameInput.value.trim() === '';
    }

    function resetPermissionForm{{ $permission->id }}() {
        const nameInput = document.getElementById('edit-permission-name-{{ $permission->id }}');
        const nameError = document.getElementById('name-error-{{ $permission->id }}');
        
        // Reset text input to original value
        nameInput.value = nameInput.dataset.originalValue;
        
        // Clear errors
        nameError.classList.add('hidden');
        nameError.textContent = '';
        nameInput.classList.remove('border-red-500');
        
        // Disable save button
        checkPermissionFormChanges{{ $permission->id }}();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('edit-permission-form-{{ $permission->id }}');
        const modal = document.getElementById('edit-permission-modal-{{ $permission->id }}');
        
        // Handle form submission with AJAX
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            const saveButton = document.getElementById('save-permission-button-{{ $permission->id }}');
            const nameError = document.getElementById('name-error-{{ $permission->id }}');
            const nameInput = document.getElementById('edit-permission-name-{{ $permission->id }}');
            
            // Clear previous errors
            nameError.classList.add('hidden');
            nameError.textContent = '';
            nameInput.classList.remove('border-red-500');
            
            // Disable button during submission
            saveButton.disabled = true;
            saveButton.innerHTML = '<span class="animate-spin inline-block size-4 border-[2px] border-current border-t-transparent text-white rounded-full mr-2"></span>Saving...';
            
            $.ajax({
                url: "{{ route('permissions.update', $permission->id) }}",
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
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { type: 'success', message: 'Permission updated successfully!' }
                    }));
                    setTimeout(() => location.reload(), 1500);
                },
                error: function(xhr) {
                    // Re-enable button
                    saveButton.disabled = false;
                    saveButton.innerHTML = 'Save changes';
                    
                    if (xhr.status === 422) {
                        // Validation errors
                        const errors = xhr.responseJSON.errors;
                        
                        // Display field-specific error
                        if (errors.name) {
                            nameError.textContent = errors.name[0];
                            nameError.classList.remove('hidden');
                            nameInput.classList.add('border-red-500');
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
        
        // Reset form when modal is closed
        if (modal) {
            modal.addEventListener('close.hs.overlay', function() {
                resetPermissionForm{{ $permission->id }}();
            });
            
            // Initial check
            checkPermissionFormChanges{{ $permission->id }}();
        }
    });
</script>