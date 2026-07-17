@props([
    'impcode',
    'itemcode',
    'itemdesc',
    'confirmText' => 'Unhide Item',
    'cancelText'  => 'Cancel'
])

<!-- Trigger button -->
<button
    type="button"
    data-hs-overlay="#unhide-action-{{ $itemcode }}"
    class="text-gray-500 hover:text-gray-800 dark:text-neutral-400 dark:hover:text-white">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
    </svg>
</button>

<!-- Unhide Confirmation Modal -->
<div id="unhide-action-{{ $itemcode }}" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white shadow-sm rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">

            <!-- Header -->
            <div class="flex justify-between items-center py-3 px-4 shadow-sm dark:border-neutral-700">
                <h3 class="font-bold text-gray-800 dark:text-white">Unhide Item</h3>
                <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400" aria-label="Close" data-hs-overlay="#unhide-action-{{ $itemcode }}">
                    <span class="sr-only">Close</span>
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Message -->
            <div class="p-4 overflow-y-auto">
                <p class="text-gray-800 dark:text-neutral-200 text-start text-sm">
                    Are you sure you want to unhide the item <strong>{{ $itemcode }}</strong>?
                </p>
            </div>

            <!-- Footer -->
            <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-neutral-200 dark:border-neutral-700">
                <button type="button"
                    class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700"
                    data-hs-overlay="#unhide-action-{{ $itemcode }}">
                    {{ $cancelText }}
                </button>

                <button type="button"
                    id="unhide-confirm-btn-{{ $itemcode }}"
                    class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-red-600 text-white hover:bg-red-700 focus:outline-none disabled:opacity-50 disabled:pointer-events-none">
                    {{ $confirmText }}
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    document.getElementById('unhide-confirm-btn-{{ $itemcode }}').addEventListener('click', function () {
        const btn   = this;
        const modal = document.getElementById('unhide-action-{{ $itemcode }}');

        btn.disabled = true;
        btn.innerHTML = '<span class="animate-spin inline-block size-4 border-[2px] border-current border-t-transparent text-white rounded-full mr-2"></span>Unhiding...';

        $.ajax({
            url: "{{ route('importables.unhide', ['impcode' => $impcode, 'itemcode' => $itemcode]) }}",
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
            },
            success: function () {
                window.HSOverlay.close(modal);
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: { type: 'success', message: 'Item unhidden successfully!' }
                }));
                setTimeout(() => location.reload(), 1000);
            },
            error: function (xhr) {
                btn.disabled = false;
                btn.innerHTML = '{{ $confirmText }}';

                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: { type: 'error', message: xhr.responseJSON?.message || 'Failed to unhide item.' }
                }));
            }
        });
    });
</script>