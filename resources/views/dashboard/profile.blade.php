<x-layouts.app>
    <div class="p-6 bg-gray-100">
        <div class="flex flex-col gap-6 max-w-7xl mx-auto bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Profile Information</h2>
            
            <!-- Full Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-2">
                    Full Name
                </label>
                <input 
                    type="text" 
                    value="{{ auth()->user()->name }}" 
                    class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" 
                    disabled
                    readonly>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-2">
                    Email Address
                </label>
                <input 
                    type="email" 
                    value="{{ auth()->user()->email }}" 
                    class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" 
                    disabled
                    readonly>
            </div>

            <!-- Role -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-2">
                    Role
                </label>
                <input 
                    type="text" 
                    value="{{ auth()->user()->roles->first()?->role_description ?? 'N/A' }}" 
                    class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm uppercase focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" 
                    disabled
                    readonly>
            </div>
        </div>
    </div>
</x-layouts.app>