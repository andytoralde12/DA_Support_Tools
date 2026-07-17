<div>
    <button 
        type="button"
        data-hs-overlay="#create-permission-modal"
        class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-600 text-white hover:bg-green-700 focus:outline-none cursor-pointer">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Create Permission
    </button>

    <div id="create-permission-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1">
        <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
            <div class="flex flex-col bg-white shadow-sm rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
                <div class="flex justify-between items-center py-3 px-4 shadow-sm dark:border-neutral-700">
                    <h3 class="font-bold text-gray-800 dark:text-white">Create New Permission</h3>
                    <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#create-permission-modal" onclick="resetCreatePermissionForm()">
                        <span class="sr-only">Close</span>
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18"></path>
                            <path d="m6 6 12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="p-4 overflow-y-auto">
                    <form id="create-permission-form" novalidate>
                        @csrf

                        <div class="mb-4">
                            <label for="create-permission-name" class="block text-sm font-medium mb-2 dark:text-white text-left">Permission Name</label>
                            <input 
                                type="text" 
                                id="create-permission-name" 
                                name="name"
                                class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-2 focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" 
                                oninput="checkCreatePermissionFormChanges()"
                                required>
                            <p id="name-error" class="text-sm text-red-600 mt-1 hidden text-left"></p>
                        </div>

                        <div class="flex justify-end items-center gap-x-2 mt-4">
                            <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#create-permission-modal" onclick="resetCreatePermissionForm()">
                                Cancel
                            </button>
                            <button 
                                type="submit" 
                                id="create-permission-button"
                                class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-600 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none"
                                disabled>
                                Create Permission
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function checkCreatePermissionFormChanges() {
            const nameInput = document.getElementById('create-permission-name');
            const createButton = document.getElementById('create-permission-button');
            
            // Check if required field has value
            const nameHasValue = nameInput && nameInput.value.trim() !== '';
            
            if (createButton) {
                createButton.disabled = !nameHasValue;
            }
        }

        function resetCreatePermissionForm() {
            const form = document.getElementById('create-permission-form');
            const nameInput = document.getElementById('create-permission-name');
            const nameError = document.getElementById('name-error');
            
            if (form) {
                // Reset the form
                form.reset();
                
                // Clear errors
                nameError.classList.add('hidden');
                nameError.textContent = '';
                nameInput.classList.remove('border-red-500');
                
                // Disable create button
                checkCreatePermissionFormChanges();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('create-permission-form');
            const modal = document.getElementById('create-permission-modal');
            
            // Handle form submission with AJAX
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(form);
                    const createButton = document.getElementById('create-permission-button');
                    const nameError = document.getElementById('name-error');
                    const nameInput = document.getElementById('create-permission-name');
                    
                    // Clear previous errors
                    nameError.classList.add('hidden');
                    nameError.textContent = '';
                    nameInput.classList.remove('border-red-500');
                    
                    // Disable button during submission
                    createButton.disabled = true;
                    createButton.innerHTML = '<span class="animate-spin inline-block size-4 border-[2px] border-current border-t-transparent text-white rounded-full mr-2"></span>Creating...';
                    
                    $.ajax({
                        url: "{{ route('permissions.store') }}",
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
                                detail: { type: 'success', message: 'Permission created successfully!' }
                            }));

                            setTimeout(() => location.reload(), 1500);
                        },
                        error: function(xhr) {
                            // Re-enable button
                            createButton.disabled = false;
                            createButton.innerHTML = 'Create Permission';
                            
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
            }
            
            // Reset form when modal is closed
            if (modal) {
                modal.addEventListener('close.hs.overlay', function() {
                    resetCreatePermissionForm();
                });
                
                // Initial check
                checkCreatePermissionFormChanges();
            }
        });
    </script>
</div>