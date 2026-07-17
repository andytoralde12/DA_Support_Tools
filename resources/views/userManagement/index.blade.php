<x-layouts.app>
    <div class="flex flex-col min-h-screen pb-16">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-3 pb-8 mt-8">
            <div class="bg-white dark:bg-neutral-800 shadow-sm rounded-lg overflow-hidden flex flex-col">
                <div class="py-4 px-4 flex flex-row items-center justify-between gap-3 border-b border-gray-200 dark:border-neutral-700">
                    <div class="relative max-w-xs w-full sm:w-auto">
                        <label class="sr-only">Search</label>
                        <input type="text" name="hs-table-with-pagination-search" id="hs-table-with-pagination-search" class="py-1.5 px-3 ps-9 pe-9 block w-full shadow-2xs border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-2 focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Search for items">
                        
                        <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
                            <svg class="size-4 text-gray-400 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                        </div>
                        
                        <button type="button" id="clear-search" class="hidden absolute inset-y-0 end-0 items-center pe-3 text-gray-400 hover:text-gray-600 dark:text-neutral-500 dark:hover:text-neutral-300">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m15 9-6 6"></path>
                                <path d="m9 9 6 6"></path>
                            </svg>
                        </button>
                    </div>
                    <x-user-management.add-action />
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                        <thead class="bg-gray-50 dark:bg-neutral-700">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Name</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Email</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Role</th>
                                <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-neutral-700 bg-white dark:bg-neutral-800" id="user-table-body">
                            @forelse($users as $user)
                                <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200">
                                        {{ $user->name }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-800 dark:text-neutral-200">
                                        <div class="max-w-xs truncate" title="{{ $user->email }}">
                                            {{ $user->email }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-800 dark:text-neutral-200">
                                        @forelse($user->roles as $role)
                                            <span class="inline-flex items-center gap-x-1.5 py-1 px-2 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800/30 dark:text-green-500">
                                                {{ ucfirst($role->role_description) }}
                                            </span>
                                        @empty
                                            <span class="text-gray-400 text-xs">No roles</span>
                                        @endforelse
                                    </td>
                                    <td class="px-6 py-4 text-end">
                                        <div class="flex justify-end gap-1.5">
                                            <x-user-management.view-action :user="$user" />
                                            <x-user-management.edit-action :user="$user" />
                                            <x-delete-action 
                                                :id="$user->id" 
                                                :route="route('users.destroy', $user->id)" 
                                                :title="'Delete User'"
                                                message="Are you sure you want to delete user <strong> {{ $user->name }} </strong>?<br>This action cannot be undone." 
                                            />
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-neutral-400">
                                        <div class="flex flex-col items-center">
                                            <p class="text-sm">No users found</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="py-3 px-4 border-t border-gray-200 dark:border-neutral-700 bg-gray-50 dark:bg-neutral-800">
                    <nav class="flex flex-col sm:flex-row items-center justify-between gap-3" aria-label="Pagination">
                        <div class="text-sm text-gray-700 dark:text-neutral-400">
                            Showing <span class="font-semibold text-gray-900 dark:text-white">{{ $users->firstItem() ?? 0 }}</span> to
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $users->lastItem() ?? 0 }}</span> of
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $users->total() }}</span> results
                        </div>

                        <div class="flex items-center gap-x-1">
                            @if ($users->onFirstPage())
                                <button type="button" disabled
                                    class="min-h-9 min-w-9 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg border border-gray-200 text-gray-400 hover:bg-gray-50 focus:outline-none disabled:opacity-50 disabled:pointer-events-none dark:border-neutral-700 dark:text-neutral-500 dark:hover:bg-neutral-800">
                                    <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m15 18-6-6 6-6"></path>
                                    </svg>
                                    <span class="hidden sm:inline">Previous</span>
                                </button>
                            @else
                                <a href="{{ $users->previousPageUrl() }}"
                                    class="min-h-9 min-w-9 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg border border-gray-200 text-gray-800 hover:bg-gray-50 focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">
                                    <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m15 18-6-6 6-6"></path>
                                    </svg>
                                    <span class="hidden sm:inline">Previous</span>
                                </a>
                            @endif

                            <div class="flex items-center gap-x-1">
                                @php
                                    $start = max($users->currentPage() - 2, 1);
                                    $end = min($start + 4, $users->lastPage());
                                    $start = max($end - 4, 1);
                                @endphp

                                @if ($start > 1)
                                    <a href="{{ $users->url(1) }}"
                                        class="min-h-9 min-w-9 flex justify-center items-center border border-gray-200 text-gray-800 hover:bg-gray-50 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">1</a>
                                    @if ($start > 2)
                                        <span class="min-h-9 flex justify-center items-center text-gray-500 py-2 px-1.5 text-sm dark:text-neutral-500">...</span>
                                    @endif
                                @endif

                                @for ($page = $start; $page <= $end; $page++)
                                    @if ($page == $users->currentPage())
                                        <button type="button" aria-current="page"
                                            class="min-h-9 min-w-9 flex justify-center items-center bg-green-600 border border-green-600 text-white py-2 px-3 text-sm rounded-lg focus:outline-none">
                                            {{ $page }}
                                        </button>
                                    @else
                                        <a href="{{ $users->url($page) }}"
                                            class="min-h-9 min-w-9 flex justify-center items-center border border-gray-200 text-gray-800 hover:bg-gray-50 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endfor

                                @if ($end < $users->lastPage())
                                    @if ($end < $users->lastPage() - 1)
                                        <span class="min-h-9 flex justify-center items-center text-gray-500 py-2 px-1.5 text-sm dark:text-neutral-500">...</span>
                                    @endif
                                    <a href="{{ $users->url($users->lastPage()) }}"
                                        class="min-h-9 min-w-9 flex justify-center items-center border border-gray-200 text-gray-800 hover:bg-gray-50 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">
                                        {{ $users->lastPage() }}
                                    </a>
                                @endif
                            </div>

                            @if ($users->hasMorePages())
                                <a href="{{ $users->nextPageUrl() }}"
                                    class="min-h-9 min-w-9 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg border border-gray-200 text-gray-800 hover:bg-gray-50 focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">
                                    <span class="hidden sm:inline">Next</span>
                                    <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6"></path>
                                    </svg>
                                </a>
                            @else
                                <button type="button" disabled
                                    class="min-h-9 min-w-9 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg border border-gray-200 text-gray-400 hover:bg-gray-50 focus:outline-none disabled:opacity-50 disabled:pointer-events-none dark:border-neutral-700 dark:text-neutral-500 dark:hover:bg-neutral-800">
                                    <span class="hidden sm:inline">Next</span>
                                    <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6"></path>
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            const searchInput = $('#hs-table-with-pagination-search');
            const clearButton = $('#clear-search');
            const userTableBody = $('#user-table-body');

            // Store original table content
            const originalTableHTML = userTableBody.html();

            // Show/hide clear button based on input and restore table on empty input
            searchInput.on('input', function () {
                if ($(this).val().length > 0) {
                    clearButton.removeClass('hidden').addClass('flex');
                } else {
                    clearButton.addClass('hidden').removeClass('flex');
                    userTableBody.html(originalTableHTML);
                    if (window.HSStaticMethods) {
                        window.HSStaticMethods.autoInit();
                    }
                }
            });

            // Search functionality
            searchInput.on('keyup', function () {
                let query = $(this).val();

                if (query.length === 0) {
                    userTableBody.html(originalTableHTML);
                    if (window.HSStaticMethods) {
                        window.HSStaticMethods.autoInit();
                    }
                    return;
                }

                $.ajax({
                    url: "{{ route('users.search') }}",
                    type: "GET",
                    data: { search: query },
                    success: function (data) {
                        userTableBody.html(data);
                        if (window.HSStaticMethods) {
                            window.HSStaticMethods.autoInit();
                        }
                    }
                });
            });

            // Clear search functionality
            clearButton.on('click', function () {
                searchInput.val('').trigger('input');
                clearButton.addClass('hidden').removeClass('flex');
                searchInput.focus();
            });
        });
    </script>
</x-layouts.app>