<div>
    <button 
        type="button"
        data-hs-overlay="#create-user-modal"
        class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-600 text-white hover:bg-green-700 focus:outline-none cursor-pointer">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Create User
    </button>

    <div id="create-user-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1">
        <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
            <div class="flex flex-col bg-white shadow-sm rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
                <div class="flex justify-between items-center py-3 px-4 shadow-sm dark:border-neutral-700">
                    <h3 class="font-bold text-gray-800 dark:text-white">Create New User</h3>
                    <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#create-user-modal" onclick="resetCreateUserForm()">
                        <span class="sr-only">Close</span>
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18"></path>
                            <path d="m6 6 12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="p-4 overflow-y-auto">
                    <form id="create-user-form" novalidate>
                        @csrf

                        <div class="mb-4">
                            <label for="create-user-email" class="block text-sm font-medium mb-2 dark:text-white text-left">Email</label>
                            <input 
                                type="email" 
                                id="create-user-email" 
                                name="email"
                                class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-2 focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" 
                                oninput="checkCreateUserFormChanges()"
                                required>
                            <p id="email-error" class="text-sm text-red-600 mt-1 hidden text-left"></p>
                        </div>

                        <div class="mb-4">
                            <label for="create-user-role" class="block text-sm font-medium mb-2 dark:text-white text-left">Role</label>
                            <select 
                                id="create-user-role" 
                                name="role" 
                                class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-2 focus:border-green-500 focus:ring-green-500 uppercase disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:focus:ring-neutral-600" 
                                oninput="checkCreateUserFormChanges()"
                                required>
                                <option value="">Select a role</option>
                                @foreach(\Spatie\Permission\Models\Role::all() as $role)
                                    <option value="{{ $role->name }}">
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach
                            </select>
                            <p id="role-error" class="text-sm text-red-600 mt-1 hidden text-left"></p>
                        </div>

                        <div class="flex justify-end items-center gap-x-2 mt-4">
                            <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#create-user-modal" onclick="resetCreateUserForm()">
                                Cancel
                            </button>
                            <button 
                                type="submit" 
                                id="create-user-button"
                                class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-600 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none"
                                disabled>
                                Create User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function checkCreateUserFormChanges() {
            const emailInput = document.getElementById('create-user-email');
            const roleInput = document.getElementById('create-user-role');
            const createButton = document.getElementById('create-user-button');
            const emailError = document.getElementById('email-error');

            const email = emailInput ? emailInput.value.trim() : '';
            const roleHasValue = roleInput && roleInput.value.trim() !== '';
            const allowedDomain = '{{ substr(strrchr(auth()->user()->email, "@"), 1) }}';

            const hasAt = email.includes('@');
            const hasDomainExtension = /\.[a-zA-Z]{2,}$/.test(email);
            const matchesCompanyDomain = email.endsWith('@' + allowedDomain);

            let errorMessage = '';

            if (email !== '' && hasAt && !hasDomainExtension) {
                errorMessage = 'Email must include a valid domain extension (e.g. .com, .ph).';
            } else if (email !== '' && hasAt && hasDomainExtension && !matchesCompanyDomain) {
                errorMessage = 'Email must match the company domain.';
            }

            if (errorMessage) {
                emailError.textContent = errorMessage;
                emailError.classList.remove('hidden');
                emailInput.classList.add('border-red-500');
            } else {
                emailError.classList.add('hidden');
                emailError.textContent = '';
                emailInput.classList.remove('border-red-500');
            }

            const hasRequiredFields = email !== '' && matchesCompanyDomain && roleHasValue;

            if (createButton) {
                createButton.disabled = !hasRequiredFields;
            }
        }

        function resetCreateUserForm() {
            const form = document.getElementById('create-user-form');
            const emailInput = document.getElementById('create-user-email');
            const roleInput = document.getElementById('create-user-role');
            const emailError = document.getElementById('email-error');
            const roleError = document.getElementById('role-error');
            
            if (form) {
                // Reset the form
                form.reset();
                
                // Clear errors
                emailError.classList.add('hidden');
                emailError.textContent = '';
                emailInput.classList.remove('border-red-500');
                
                roleError.classList.add('hidden');
                roleError.textContent = '';
                roleInput.classList.remove('border-red-500');
                
                // Disable create button
                checkCreateUserFormChanges();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('create-user-form');
            const modal = document.getElementById('create-user-modal');
            
            // Handle form submission with AJAX
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(form);
                    const createButton = document.getElementById('create-user-button');
                    const emailError = document.getElementById('email-error');
                    const roleError = document.getElementById('role-error');
                    const emailInput = document.getElementById('create-user-email');
                    const roleInput = document.getElementById('create-user-role');
                    
                    // Clear previous errors
                    emailError.classList.add('hidden');
                    emailError.textContent = '';
                    emailInput.classList.remove('border-red-500');
                    
                    roleError.classList.add('hidden');
                    roleError.textContent = '';
                    roleInput.classList.remove('border-red-500');
                    
                    // Disable button during submission
                    createButton.disabled = true;
                    createButton.innerHTML = '<span class="animate-spin inline-block size-4 border-[2px] border-current border-t-transparent text-white rounded-full mr-2"></span>Creating...';
                    
                    $.ajax({
                        url: "{{ route('users.store') }}",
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
                                detail: { type: 'success', message: 'User created successfully!' }
                            }));

                            setTimeout(() => location.reload(), 1500);
                        },
                        error: function(xhr) {
                            // Re-enable button
                            createButton.disabled = false;
                            createButton.innerHTML = 'Create User';
                            
                            if (xhr.status === 422) {
                                // Validation errors
                                const errors = xhr.responseJSON.errors;
                                
                                // Display field-specific errors
                                if (errors.email) {
                                    emailError.textContent = errors.email[0];
                                    emailError.classList.remove('hidden');
                                    emailInput.classList.add('border-red-500');
                                }
                                
                                if (errors.role) {
                                    roleError.textContent = errors.role[0];
                                    roleError.classList.remove('hidden');
                                    roleInput.classList.add('border-red-500');
                                }
                            } else {
                                // Other errors
                                emailError.textContent = 'An error occurred. Please try again.';
                                emailError.classList.remove('hidden');
                                emailInput.classList.add('border-red-500');
                            }
                        }
                    });
                });
            }
            
            // Reset form when modal is closed
            if (modal) {
                modal.addEventListener('close.hs.overlay', function() {
                    resetCreateUserForm();
                });
                
                // Initial check
                checkCreateUserFormChanges();
            }
        });
    </script>
</div>