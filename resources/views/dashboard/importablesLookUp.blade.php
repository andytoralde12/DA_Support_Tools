<x-layouts.app>
    <div class="flex flex-col min-h-screen pb-16">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-3 pb-8 mt-8">
            <div class="flex items-center gap-1 p-2 bg-white border border-gray-200 dark:bg-neutral-800 dark:border-neutral-700 rounded-lg mb-2">
                <button id="tab-lookup"
                        onclick="switchTab('lookup')"
                        class="tab-btn px-4 py-1.5 text-sm font-medium rounded-md transition-colors shadow
                            {{ request()->get('tab') === 'logs' ? 'bg-white text-gray-600 hover:bg-gray-50 dark:bg-neutral-800 dark:text-neutral-300' : 'bg-green-600 text-white' }}">
                    Importables Lookup
                </button>
                <button id="tab-logs"
                        onclick="switchTab('logs')"
                        class="tab-btn px-4 py-1.5 text-sm font-medium rounded-md transition-colors
                            {{ request()->get('tab') === 'logs' ? 'bg-green-600 text-white shadow' : 'bg-white text-gray-600 hover:bg-gray-50 dark:bg-neutral-800 dark:text-neutral-300' }}">
                    View Logs
                </button>
            </div>
            <div class="bg-white dark:bg-neutral-800 shadow-sm rounded-lg overflow-hidden flex flex-col">
        
                <div class="py-4 px-4 flex flex-col gap-3">
                    <div>
                        <h2 id="page-title" class="text-lg font-semibold text-gray-800 dark:text-white">
                            {{ request()->get('tab') === 'logs' ? 'Activity Logs' : 'Importables Lookup' }}
                        </h2>
                    </div>

                    <div id="search-bar-section" class="{{ request()->get('tab') === 'logs' ? 'hidden' : '' }}">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                            <div class="flex items-center rounded-lg shadow-md">
                                <div class="">
                                    <select id="search-field" dir="ltr" class="rounded-s-lg border border-gray-300 focus:outline-none focus:ring-0 focus:border-green-500 py-2 px-2">
                                        <option value="" disabled selected>Select Category</option>
                                        <option value="commodityCode">Commodity Code</option>
                                        <option value="itemCode">Item Code</option>
                                    </select>
                                </div>
                                <div class="relative flex-1">
                                    <input type="text"
                                           id="search-keyword"
                                           class="rounded-r-lg border border-gray-300 pr-8 focus:outline-none focus:ring-0 focus:border-green-500 py-2 px-2"
                                           placeholder="Keyword">
                                    <button type="button"
                                            id="clear-keyword"
                                            class="hidden absolute inset-y-0 end-0 items-center pe-2.5 text-gray-400 hover:text-gray-600 dark:text-neutral-500 dark:hover:text-neutral-300">
                                        <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"/>
                                            <path d="m15 9-6 6"/><path d="m9 9 6 6"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <button type="button"
                                    id="search-btn"
                                    class="inline-flex items-center justify-center gap-x-1.5 py-2 px-5 h-9.5 rounded-lg text-sm font-medium bg-green-600 hover:bg-green-700 active:bg-green-800 text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-1 transition-colors whitespace-nowrap dark:focus:ring-offset-neutral-800">
                                Search
                            </button>

                            <button type="button"
                                    id="reset-btn"
                                    class="hidden items-center justify-center gap-x-1.5 py-2 px-4 h-9.5 rounded-lg text-sm font-medium border border-gray-300 text-gray-600 hover:bg-gray-50 focus:outline-none transition-colors dark:border-neutral-700 dark:text-neutral-400 dark:hover:bg-neutral-700 whitespace-nowrap">
                                Clear
                            </button>
                        </div>

                        <div id="active-filter-badge" class="hidden items-center gap-2 mt-2">
                            <span class="text-xs text-gray-500 dark:text-neutral-400">Filtered by:</span>
                            <span id="active-filter-text" class="inline-flex items-center gap-1 py-0.5 px-2.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800/30 dark:text-green-400"></span>
                        </div>
                    </div>
                </div>

                <div id="panel-lookup" class="{{ request()->get('tab') === 'logs' ? 'hidden' : '' }}">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                            <thead class="bg-gray-50 dark:bg-neutral-700 sticky top-0">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Imp Code</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Item Code</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Commodity Code</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 min-w-50">Commodity Desc</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">HSCode</th>
                                    <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Status</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 min-w-37.5">Scientific Name</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Agency1</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Division</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Agency3</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Validity</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 min-w-45">Exporter</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">CO</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 min-w-50">PSource</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 min-w-45">Manufacturer</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">LTO Reg No</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Validity2</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Uploaded By</th>
                                    <th scope="col" class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700 bg-white dark:bg-neutral-800" id="data-table-body">
                                @foreach($data as $item)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50 transition-colors">
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">{{ $item->ImpCode }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">{{ $item->ItemCode }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">{{ $item->commodityCode }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-neutral-300">
                                            <div class="max-w-xs truncate" title="{{ $item->commodityDesc }}">{{ $item->commodityDesc }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-neutral-300">
                                            <div class="max-w-xs truncate" title="{{ $item->HSCode }}">{{ $item->HSCode }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-center">
                                            <span class="inline-flex items-center gap-x-1.5 py-1 px-2 rounded-full text-xs font-medium 
                                                {{ $item->Status === 'A' ? 'bg-green-100 text-green-800 dark:bg-green-800/30 dark:text-green-500' : 'bg-gray-100 text-gray-800 dark:bg-gray-800/30 dark:text-gray-500' }}">
                                                {{ $item->Status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-neutral-300">
                                            <div class="max-w-37.5 truncate italic" title="{{ $item->ScientificName }}">{{ $item->ScientificName ?: '-' }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">{{ $item->agency1 }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">{{ $item->division }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">{{ $item->agency3 }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">
                                            {{ $item->validity ? \Carbon\Carbon::parse($item->validity)->format('M d, Y') : '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-neutral-300">
                                            <div class="max-w-45 truncate" title="{{ $item->Exporter }}">{{ $item->Exporter ?: '-' }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">{{ $item->CO }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-neutral-300">
                                            <div class="max-w-50 truncate" title="{{ $item->PSource }}">{{ $item->PSource ?: '-' }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-neutral-300">
                                            <div class="max-w-45 truncate" title="{{ $item->Manufacturer }}">{{ $item->Manufacturer ?: '-' }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">{{ $item->LTORegNo ?: '-' }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">
                                            {{ $item->validity2 ? \Carbon\Carbon::parse($item->validity2)->format('M d, Y') : '-' }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">{{ $item->UploadedBy }}</td>
                                        <td class="px-4 py-3">
                                            @if($item->agency1 == 'BAI' && $item->division == 'AFSD')
                                                <div class="flex items-center justify-center gap-2">
                                                    <x-importables-look-up.add-action :data="$item" />
                                                    <x-importables-look-up.edit-action :data="$item" />
                                                    @if ($item->hasIndentor && $item->ImpCode !== $item->hasIndentor)
                                                        <x-importables-look-up.replicate-action :data="$item" />
                                                    @endif
                                                    @if ($item->Status == 'A')
                                                        @if ($item->isHidden == '0')
                                                            <x-importables-look-up.hide-action 
                                                                :impcode="$item->ImpCode" 
                                                                :itemcode="$item->ItemCode" 
                                                                :itemdesc="$item->commodityDesc" 
                                                            />
                                                        @else 
                                                            <x-importables-look-up.unhide-action 
                                                                :impcode="$item->ImpCode" 
                                                                :itemcode="$item->ItemCode" 
                                                                :itemdesc="$item->commodityDesc" 
                                                            />
                                                        @endif
                                                    @endif
                                                </div>
                                            @else
                                                <div class="flex items-center justify-center gap-2">
                                                    <x-importables-look-up.edit-action :data="$item" />
                                                    @if ($item->Status == 'N')
                                                        <x-delete-action 
                                                            :id="$item->ImpCode" 
                                                            :route="route('importables.destroy', [$item->ImpCode, $item->ItemCode])" 
                                                            :title="'Delete Item'"
                                                            message="Are you sure you want to delete item <strong> {{ $item->ItemCode }} </strong>? This action cannot be undone." 
                                                        />
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if($data->isEmpty())
                            <div class="px-6 py-16 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-neutral-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z" />
                                </svg>
                                @if(request()->filled('item_code') || request()->filled('commodity_code'))
                                    <h3 class="mt-3 text-sm font-medium text-gray-900 dark:text-white">
                                        No items found matching "{{ request()->item_code ?? request()->commodity_code }}"
                                    </h3>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-neutral-400">Try a different keyword or category.</p>
                                @else
                                    <h3 class="mt-3 text-sm font-medium text-gray-900 dark:text-white">Search to view records</h3>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-neutral-400">Select a category and enter a keyword to get started.</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    @if($data->isNotEmpty())
                        <div class="py-3 px-4 border-t border-gray-200 dark:border-neutral-700 bg-gray-50 dark:bg-neutral-800">
                            <nav class="flex flex-col sm:flex-row items-center justify-between gap-3" aria-label="Pagination">
                                <div class="text-sm text-gray-700 dark:text-neutral-400">
                                    Showing <span class="font-semibold text-gray-900 dark:text-white">{{ $data->firstItem() ?? 0 }}</span> to 
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $data->lastItem() ?? 0 }}</span> of 
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $data->total() }}</span> results
                                </div>
                                <div class="flex items-center gap-x-1">
                                    @if ($data->onFirstPage())
                                        <button type="button" class="min-h-9 min-w-9 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg border border-gray-200 text-gray-400 hover:bg-gray-50 focus:outline-none disabled:opacity-50 disabled:pointer-events-none dark:border-neutral-700 dark:text-neutral-500 dark:hover:bg-neutral-800" disabled>
                                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"></path></svg>
                                            <span class="hidden sm:inline">Previous</span>
                                        </button>
                                    @else
                                        <a href="{{ $data->previousPageUrl() }}" class="min-h-9 min-w-9 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg border border-gray-200 text-gray-800 hover:bg-gray-50 focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">
                                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"></path></svg>
                                            <span class="hidden sm:inline">Previous</span>
                                        </a>
                                    @endif

                                    <div class="flex items-center gap-x-1">
                                        @php
                                            $start = max($data->currentPage() - 2, 1);
                                            $end = min($start + 4, $data->lastPage());
                                            $start = max($end - 4, 1);
                                        @endphp
                                        @if($start > 1)
                                            <a href="{{ $data->url(1) }}" class="min-h-9 min-w-9 flex justify-center items-center border border-gray-200 text-gray-800 hover:bg-gray-50 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">1</a>
                                            @if($start > 2)
                                                <span class="min-h-9 flex justify-center items-center text-gray-500 py-2 px-1.5 text-sm dark:text-neutral-500">...</span>
                                            @endif
                                        @endif
                                        @for ($page = $start; $page <= $end; $page++)
                                            @if ($page == $data->currentPage())
                                                <button type="button" class="min-h-9 min-w-9 flex justify-center items-center bg-green-600 border border-green-600 text-white py-2 px-3 text-sm rounded-lg focus:outline-none" aria-current="page">{{ $page }}</button>
                                            @else
                                                <a href="{{ $data->url($page) }}" class="min-h-9 min-w-9 flex justify-center items-center border border-gray-200 text-gray-800 hover:bg-gray-50 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">{{ $page }}</a>
                                            @endif
                                        @endfor
                                        @if($end < $data->lastPage())
                                            @if($end < $data->lastPage() - 1)
                                                <span class="min-h-9 flex justify-center items-center text-gray-500 py-2 px-1.5 text-sm dark:text-neutral-500">...</span>
                                            @endif
                                            <a href="{{ $data->url($data->lastPage()) }}" class="min-h-9 min-w-9 flex justify-center items-center border border-gray-200 text-gray-800 hover:bg-gray-50 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">{{ $data->lastPage() }}</a>
                                        @endif
                                    </div>

                                    @if ($data->hasMorePages())
                                        <a href="{{ $data->nextPageUrl() }}" class="min-h-9 min-w-9 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg border border-gray-200 text-gray-800 hover:bg-gray-50 focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">
                                            <span class="hidden sm:inline">Next</span>
                                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"></path></svg>
                                        </a>
                                    @else
                                        <button type="button" class="min-h-9 min-w-9 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg border border-gray-200 text-gray-400 hover:bg-gray-50 focus:outline-none disabled:opacity-50 disabled:pointer-events-none dark:border-neutral-700 dark:text-neutral-500 dark:hover:bg-neutral-800" disabled>
                                            <span class="hidden sm:inline">Next</span>
                                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"></path></svg>
                                        </button>
                                    @endif
                                </div>
                            </nav>
                        </div>
                    @endif
                </div>

                <div id="panel-logs" class="{{ request()->get('tab') === 'logs' ? '' : 'hidden' }}">
                    <div class="py-3 px-4 border-b border-gray-200 dark:border-neutral-700 flex flex-col sm:flex-row sm:items-center gap-2">
                        <div class="flex items-center rounded-lg shadow-md">
                            <select id="logs-search-field" class="rounded-s-lg border border-gray-300 focus:outline-none focus:ring-0 focus:border-green-500 py-2 px-2">
                                <option value="" disabled selected>Select Category</option>
                                <option value="record_id">Item Code</option>
                                <option value="user_id">Performed By</option>
                                <option value="action">Action</option>
                            </select>
                            <div class="relative flex-1">
                                <input type="text"
                                    id="logs-search-keyword"
                                    class="rounded-r-lg border border-gray-300 pr-8 focus:outline-none focus:ring-0 focus:border-green-500 py-2 px-2"
                                    placeholder="Keyword">
                                <button type="button"
                                        id="logs-clear-keyword"
                                        class="hidden absolute inset-y-0 end-0 items-center pe-2.5 text-gray-400 hover:text-gray-600 dark:text-neutral-500 dark:hover:text-neutral-300">
                                    <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"/>
                                        <path d="m15 9-6 6"/><path d="m9 9 6 6"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <button type="button"
                                id="logs-search-btn"
                                class="inline-flex items-center justify-center gap-x-1.5 py-2 px-5 h-9.5 rounded-lg text-sm font-medium bg-green-600 hover:bg-green-700 text-white focus:outline-none transition-colors whitespace-nowrap">
                            Search
                        </button>
                        <button type="button"
                                id="logs-reset-btn"
                                class="hidden items-center justify-center gap-x-1.5 py-2 px-4 h-9.5 rounded-lg text-sm font-medium border border-gray-300 text-gray-600 hover:bg-gray-50 focus:outline-none transition-colors dark:border-neutral-700 dark:text-neutral-400 dark:hover:bg-neutral-700 whitespace-nowrap">
                            Clear
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                            <thead class="bg-gray-50 dark:bg-neutral-700 sticky top-0">
                                <tr>
                                    <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Date & Time</th>
                                    <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Performed By</th>
                                    <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Action</th>
                                    <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Original Item Code</th>
                                    <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 whitespace-nowrap">Item Code</th>
                                    <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 min-w-64">Old Values</th>
                                    <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 min-w-64">New Values</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700 bg-white dark:bg-neutral-800">
                                @forelse($logs as $log)
                                    @php
                                        $oldValues = is_string($log->old_values) ? json_decode($log->old_values, true) : (array) $log->old_values;
                                        $newValues = is_string($log->new_values) ? json_decode($log->new_values, true) : (array) $log->new_values;
                                    @endphp
                                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50 transition-colors">
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">
                                            {{ \Carbon\Carbon::parse($log->created_at)->format('M d, Y h:i A') }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">
                                            {{ $log->user_id }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="inline-flex items-center py-1 px-2.5 rounded-full text-xs font-medium
                                                {{ match($log->action) {
                                                    'Created' => 'bg-green-100 text-green-800 dark:bg-green-800/30 dark:text-green-400',
                                                    'Updated' => 'bg-blue-100 text-blue-800 dark:bg-blue-800/30 dark:text-blue-400',
                                                    'Deleted' => 'bg-red-100 text-red-800 dark:bg-red-800/30 dark:text-red-400',
                                                    default   => 'bg-gray-100 text-gray-800 dark:bg-gray-800/30 dark:text-gray-400',
                                                } }}">
                                                {{ $log->action }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">
                                            {{ $log->original_record_id }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-300">
                                            {{ $log->record_id }}
                                        </td>
                                        {{-- Old Values --}}
                                        <td class="px-4 py-3 text-sm">
                                            @if(!empty($oldValues))
                                                <ul class="space-y-0.5">
                                                    @foreach($oldValues as $key => $value)
                                                        <li>
                                                            <span class="font-medium text-gray-500 dark:text-neutral-400">{{ $key }}:</span>
                                                            <span class="text-red-600 dark:text-red-400">
                                                                {{ is_array($value) ? json_encode($value) : ($value ?? '-') }}
                                                            </span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <span class="text-gray-400 dark:text-neutral-500">-</span>
                                            @endif
                                        </td>
                                        {{-- New Values --}}
                                        <td class="px-4 py-3 text-sm">
                                            @if(!empty($newValues))
                                                <ul class="space-y-0.5">
                                                    @foreach($newValues as $key => $value)
                                                        <li>
                                                            <span class="font-medium text-gray-500 dark:text-neutral-400">{{ $key }}:</span>
                                                            <span class="text-green-600 dark:text-green-400">
                                                                {{ is_array($value) ? json_encode($value) : ($value ?? '-') }}
                                                            </span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <span class="text-gray-400 dark:text-neutral-500">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-16 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-neutral-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            <p class="mt-3 text-sm text-gray-500 dark:text-neutral-400">No activity logs found.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Logs Pagination --}}
                    @if(isset($logs) && $logs->hasPages())
                        <div class="py-3 px-4 border-t border-gray-200 dark:border-neutral-700 bg-gray-50 dark:bg-neutral-800">
                            <nav class="flex flex-col sm:flex-row items-center justify-between gap-3" aria-label="Logs Pagination">
                                <div class="text-sm text-gray-700 dark:text-neutral-400">
                                    Showing <span class="font-semibold text-gray-900 dark:text-white">{{ $logs->firstItem() ?? 0 }}</span> to
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $logs->lastItem() ?? 0 }}</span> of
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $logs->total() }}</span> results
                                </div>

                                <div class="flex items-center gap-x-1">
                                    {{-- Previous --}}
                                    @if ($logs->onFirstPage())
                                        <button type="button" disabled class="min-h-9 min-w-9 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg border border-gray-200 text-gray-400 disabled:opacity-50 disabled:pointer-events-none dark:border-neutral-700 dark:text-neutral-500 dark:hover:bg-neutral-800">
                                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"></path></svg>
                                            <span class="hidden sm:inline">Previous</span>
                                        </button>
                                    @else
                                        <a href="{{ $logs->previousPageUrl() }}&tab=logs" class="min-h-9 min-w-9 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg border border-gray-200 text-gray-800 hover:bg-gray-50 focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">
                                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"></path></svg>
                                            <span class="hidden sm:inline">Previous</span>
                                        </a>
                                    @endif

                                    {{-- Page Numbers --}}
                                    <div class="flex items-center gap-x-1">
                                        @php
                                            $logStart = max($logs->currentPage() - 2, 1);
                                            $logEnd   = min($logStart + 4, $logs->lastPage());
                                            $logStart = max($logEnd - 4, 1);
                                        @endphp

                                        @if($logStart > 1)
                                            <a href="{{ $logs->url(1) }}&tab=logs" class="min-h-9 min-w-9 flex justify-center items-center border border-gray-200 text-gray-800 hover:bg-gray-50 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">1</a>
                                            @if($logStart > 2)
                                                <span class="min-h-9 flex justify-center items-center text-gray-500 py-2 px-1.5 text-sm dark:text-neutral-500">...</span>
                                            @endif
                                        @endif

                                        @for ($page = $logStart; $page <= $logEnd; $page++)
                                            @if ($page == $logs->currentPage())
                                                <button type="button" class="min-h-9 min-w-9 flex justify-center items-center bg-green-600 border border-green-600 text-white py-2 px-3 text-sm rounded-lg focus:outline-none" aria-current="page">{{ $page }}</button>
                                            @else
                                                <a href="{{ $logs->url($page) }}&tab=logs" class="min-h-9 min-w-9 flex justify-center items-center border border-gray-200 text-gray-800 hover:bg-gray-50 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">{{ $page }}</a>
                                            @endif
                                        @endfor

                                        @if($logEnd < $logs->lastPage())
                                            @if($logEnd < $logs->lastPage() - 1)
                                                <span class="min-h-9 flex justify-center items-center text-gray-500 py-2 px-1.5 text-sm dark:text-neutral-500">...</span>
                                            @endif
                                            <a href="{{ $logs->url($logs->lastPage()) }}&tab=logs" class="min-h-9 min-w-9 flex justify-center items-center border border-gray-200 text-gray-800 hover:bg-gray-50 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">{{ $logs->lastPage() }}</a>
                                        @endif
                                    </div>

                                    {{-- Next --}}
                                    @if ($logs->hasMorePages())
                                        <a href="{{ $logs->nextPageUrl() }}&tab=logs" class="min-h-9 min-w-9 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg border border-gray-200 text-gray-800 hover:bg-gray-50 focus:outline-none focus:bg-gray-50 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800">
                                            <span class="hidden sm:inline">Next</span>
                                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"></path></svg>
                                        </a>
                                    @else
                                        <button type="button" disabled class="min-h-9 min-w-9 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg border border-gray-200 text-gray-400 disabled:opacity-50 disabled:pointer-events-none dark:border-neutral-700 dark:text-neutral-500 dark:hover:bg-neutral-800">
                                            <span class="hidden sm:inline">Next</span>
                                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"></path></svg>
                                        </button>
                                    @endif
                                </div>
                            </nav>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            const isLookup = tab === 'lookup';

            document.getElementById('panel-lookup').classList.toggle('hidden', !isLookup);
            document.getElementById('panel-logs').classList.toggle('hidden', isLookup);
            document.getElementById('search-bar-section').classList.toggle('hidden', !isLookup);

            document.getElementById('page-title').textContent = isLookup ? 'Importables Lookup' : 'Activity Logs';

            const activeClass   = ['bg-green-600', 'text-white', 'shadow'];
            const inactiveClass = ['bg-white', 'text-gray-600', 'hover:bg-gray-50', 'dark:bg-neutral-800', 'dark:text-neutral-300', 'dark:hover:bg-neutral-700'];

            const lookupBtn = document.getElementById('tab-lookup');
            const logsBtn   = document.getElementById('tab-logs');

            if (isLookup) {
                lookupBtn.classList.add(...activeClass);
                lookupBtn.classList.remove(...inactiveClass);
                logsBtn.classList.remove(...activeClass);
                logsBtn.classList.add(...inactiveClass);
            } else {
                logsBtn.classList.add(...activeClass);
                logsBtn.classList.remove(...inactiveClass);
                lookupBtn.classList.remove(...activeClass);
                lookupBtn.classList.add(...inactiveClass);
            }
        }

        $(document).ready(function () {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('tab') === 'logs') {
                switchTab('logs');
            }

            function showToast(type, message) {
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: { type, message }
                }));
            }

            const itemCode     = urlParams.get('item_code');
            const commodityCode = urlParams.get('commodity_code');

            if (itemCode) {
                $('#search-field').val('itemCode');
                $('#search-keyword').val(itemCode).trigger('input');
                $('#clear-keyword').removeClass('hidden').addClass('flex');
                showFilterBadge('Item Code', itemCode);
                $('#reset-btn').removeClass('hidden').addClass('inline-flex');
            } else if (commodityCode) {
                $('#search-field').val('commodityCode');
                $('#search-keyword').val(commodityCode).trigger('input');
                $('#clear-keyword').removeClass('hidden').addClass('flex');
                showFilterBadge('Commodity Code', commodityCode);
                $('#reset-btn').removeClass('hidden').addClass('inline-flex');
            }

            function showFilterBadge(label, keyword) {
                $('#active-filter-text').text(label + ': ' + keyword);
                $('#active-filter-badge').removeClass('hidden').addClass('flex');
            }

            $('#search-keyword').on('input', function () {
                if ($(this).val().length > 0) {
                    $('#clear-keyword').removeClass('hidden').addClass('flex');
                } else {
                    $('#clear-keyword').addClass('hidden').removeClass('flex');
                }
            });

            $('#clear-keyword').on('click', function () {
                $('#search-keyword').val('').trigger('input').focus();
            });

            $('#search-btn').on('click', function () {
                const field   = $('#search-field').val();
                const keyword = $('#search-keyword').val().trim();

                if (!field) {
                    showToast('error', 'Please select a category first.');
                    $('#search-field').focus();
                    return;
                }
                if (!keyword) {
                    showToast('warning', 'Please enter a keyword.');
                    $('#search-keyword').focus();
                    return;
                }

                const paramKey = field === 'itemCode' ? 'item_code' : 'commodity_code';
                const url = new URL(window.location.href);
                url.searchParams.set(paramKey, keyword);
                url.searchParams.delete(field === 'itemCode' ? 'commodity_code' : 'item_code');
                url.searchParams.delete('page');

                url.searchParams.delete('log_field');
                url.searchParams.delete('log_keyword');
                url.searchParams.delete('logs_page');
                url.searchParams.set('tab', 'lookup');

                window.location.href = url.toString();
            });

            $('#search-keyword').on('keydown', function (e) {
                if (e.key === 'Enter') $('#search-btn').trigger('click');
            });

            $('#reset-btn').on('click', function () {
                window.location.href = "{{ route('dashboard.importables') }}";
            });

            // For Logs Tab
            const logField   = urlParams.get('log_field');
            const logKeyword = urlParams.get('log_keyword');

            if (logField && logKeyword) {
                $('#logs-search-field').val(logField);
                $('#logs-search-keyword').val(logKeyword);
                $('#logs-clear-keyword').removeClass('hidden').addClass('flex');
                $('#logs-reset-btn').removeClass('hidden').addClass('inline-flex');
            }

            // Logs search button
            $('#logs-search-btn').on('click', function () {
                const field   = $('#logs-search-field').val();
                const keyword = $('#logs-search-keyword').val().trim();

                if (!field) {
                    showToast('error', 'Please select a category first.');
                    return;
                }
                if (!keyword) {
                    showToast('warning', 'Please enter a keyword.');
                    return;
                }

                const url = new URL(window.location.href);
                url.searchParams.set('log_field', field);
                url.searchParams.set('log_keyword', keyword);
                url.searchParams.set('tab', 'logs');
                url.searchParams.delete('logs_page');

                url.searchParams.delete('item_code');
                url.searchParams.delete('commodity_code');
                url.searchParams.delete('page');
                
                window.location.href = url.toString();
            });

            $('#logs-search-keyword').on('keydown', function (e) {
                if (e.key === 'Enter') $('#logs-search-btn').trigger('click');
            });

            $('#logs-search-keyword').on('input', function () {
                if ($(this).val().length > 0) {
                    $('#logs-clear-keyword').removeClass('hidden').addClass('flex');
                } else {
                    $('#logs-clear-keyword').addClass('hidden').removeClass('flex');
                }
            });

            $('#logs-clear-keyword').on('click', function () {
                $('#logs-search-keyword').val('').trigger('input').focus();
            });

            // Logs reset button
            $('#logs-reset-btn').on('click', function () {
                const url = new URL(window.location.href);
                url.searchParams.delete('log_field');
                url.searchParams.delete('log_keyword');
                url.searchParams.delete('logs_page');
                url.searchParams.set('tab', 'logs');
                window.location.href = url.toString();
            });
        });
    </script>
</x-layouts.app>