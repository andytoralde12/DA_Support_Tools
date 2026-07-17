@props([
    'impcode',
    'itemcode',
    'itemdesc',
    'confirmText' => 'Hide Item',
    'cancelText'  => 'Cancel'
])

<!-- Trigger button -->
<button
    type="button"
    data-hs-overlay="#hide-action-{{ $itemcode }}"
    class="text-gray-500 hover:text-gray-800 dark:text-neutral-400 dark:hover:text-white">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
    </svg>
</button>

<!-- Hide Confirmation Modal -->
<div id="hide-action-{{ $itemcode }}" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white shadow-sm rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">

            <!-- Header -->
            <div class="flex justify-between items-center py-3 px-4 shadow-sm dark:border-neutral-700">
                <h3 class="font-bold text-gray-800 dark:text-white">Hide Item</h3>
                <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400" aria-label="Close" data-hs-overlay="#hide-action-{{ $itemcode }}">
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
                    Are you sure you want to hide the item <strong>{{ $itemcode }}</strong>?
                </p>
            </div>

            <!-- Footer -->
            <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-neutral-200 dark:border-neutral-700">
                <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700" data-hs-overlay="#hide-action-{{ $itemcode }}">
                    {{ $cancelText }}
                </button>

                <button
                    type="button"
                    id="hide-confirm-btn-{{ $itemcode }}"
                    class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-red-600 text-white hover:bg-red-700 focus:outline-none focus:bg-red-700 disabled:opacity-50 disabled:pointer-events-none">
                    {{ $confirmText }}
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal  = document.getElementById('hide-action-{{ $itemcode }}');
        const button = document.getElementById('hide-confirm-btn-{{ $itemcode }}');

        button.addEventListener('click', function () {
            button.disabled = true;
            button.innerHTML = '<span class="animate-spin inline-block size-4 border-[2px] border-current border-t-transparent text-white rounded-full mr-2"></span>Hiding...';

            fetch("{{ route('importables.hide', ['impcode' => $impcode, 'itemcode' => $itemcode]) }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: new FormData()
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const closeBtn = modal.querySelector('[data-hs-overlay]');
                    if (closeBtn) closeBtn.click();

                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { type: 'success', message: 'Item hidden successfully!' }
                    }));

                    setTimeout(() => location.reload(), 1000);
                } else {
                    button.disabled = false;
                    button.innerHTML = '{{ $confirmText }}';
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { type: 'error', message: data.message || 'Failed to hide item.' }
                    }));
                }
            })
            .catch(() => {
                button.disabled = false;
                button.innerHTML = '{{ $confirmText }}';
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: { type: 'error', message: 'An error occurred. Please try again.' }
                }));
            });
        });

        modal.addEventListener('close.hs.overlay', function () {
            button.disabled = false;
            button.innerHTML = '{{ $confirmText }}';
        });
    });
</script>