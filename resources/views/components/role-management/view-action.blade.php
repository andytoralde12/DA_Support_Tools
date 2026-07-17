@props(['role'])

<button 
    type="button"
    data-hs-overlay="#view-role-modal-{{ $role->id }}"
    class="text-blue-600 hover:text-blue-800">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.641 0-8.573-3.007-9.964-7.178Z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
    </svg>
</button>

<div id="view-role-modal-{{ $role->id }}" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white shadow-sm rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">
            <div class="flex justify-between items-center py-3 px-4 shadow-sm dark:border-neutral-700">
                <h3 class="font-bold text-gray-800 dark:text-white">View Role</h3>
                <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#view-role-modal-{{ $role->id }}">
                    <span class="sr-only">Close</span>
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="p-4 overflow-y-auto">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2 dark:text-white text-left">Role Name</label>
                    <p class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm bg-gray-50 text-gray-800 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 text-left">
                        {{ $role->name }}
                    </p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2 dark:text-white text-left">Description</label>
                    <p class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm bg-gray-50 text-gray-800 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 text-left">
                        {{ $role->role_description }}
                    </p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2 dark:text-white text-left">Permissions</label>
                    <div class="p-2 border border-gray-200 rounded-lg dark:border-neutral-700 grid grid-cols-1 sm:grid-cols-2 gap-4 space-x-4 max-h-60 overflow-y-auto bg-gray-50 dark:bg-neutral-900">
                        @forelse($role->permissions as $permission)
                            <div class="flex items-center gap-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4 text-green-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5"/>
                                </svg>
                                <span class="text-sm text-gray-800 dark:text-neutral-400">{{ $permission->name }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 dark:text-neutral-400 col-span-3">No permissions assigned</p>
                        @endforelse
                    </div>
                </div>

                <div class="flex justify-end mt-4">
                    <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700 dark:focus:bg-neutral-700" data-hs-overlay="#view-role-modal-{{ $role->id }}">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>