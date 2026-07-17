@props(['data'])

@php
    $agency   = trim($data->agency1);
    $division = trim($data->division ?? '');

    $isBaiAfsd = $agency === 'BAI' && $division === 'AFSD';
    $isBaiNvqs = $agency === 'BAI' && $division === 'NVQS';
    $isBpi     = $agency === 'BPI';
    $isBfar    = $agency === 'BFAR';

    // Per-agency editable fields
    $editableCommodityCode  = $isBpi;
    $editableCommodityDesc  = $isBaiNvqs || $isBpi || $isBfar;
    $editableHSCode         = $isBaiNvqs || $isBpi || $isBfar;
    $editableStatus         = $isBaiAfsd && $data->Status === 'E';
    $editableScientificName = $isBpi || $isBfar;
    $editableDivision       = $isBpi || $isBfar;
    $editableAgency3        = $isBaiAfsd || $isBaiNvqs;
    $editableValidity       = $isBaiAfsd;
    $editableExporter       = $isBaiNvqs || $isBpi || $isBfar;
    $editableCO             = $isBaiNvqs || $isBpi || $isBfar;
    $editablePSource        = $isBpi;
    $editableManufacturer   = $isBaiNvqs;
    $editableLTORegNo       = $isBaiNvqs;
    $editableValidity2      = $isBaiAfsd;
@endphp

<button
    type="button"
    data-hs-overlay="#edit-item-modal-{{ $data->ItemCode }}"
    class="text-green-600 hover:text-green-800">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
    </svg>
</button>

<div id="edit-item-modal-{{ $data->ItemCode }}" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-4xl sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white shadow-sm rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700">
            <div class="flex justify-between items-center py-3 px-6 border-b border-gray-200 dark:border-neutral-700">
                <h3 class="font-bold text-gray-800 dark:text-white">Edit Item</h3>
                <button type="button"
                    class="size-8 inline-flex justify-center items-center rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 dark:bg-neutral-700 dark:text-neutral-400"
                    data-hs-overlay="#edit-item-modal-{{ $data->ItemCode }}"
                    onclick="resetEditForm('{{ $data->ItemCode }}')">
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-6 overflow-y-auto">
                <form id="edit-form-{{ $data->ItemCode }}" action="{{ route('importables.update', [$data->ImpCode, $data->ItemCode]) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <ul class="text-sm text-red-600 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Imp Code</label>
                            <input type="text" value="{{ $data->ImpCode }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Item Code</label>
                            <input type="text" value="{{ $data->ItemCode }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Commodity Code</label>
                            @if ($editableCommodityCode)
                                <input type="text" name="commodityCode" value="{{ old('commodityCode', $data->commodityCode) }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->commodityCode }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')"
                                    required>
                            @else
                                <input type="text" value="{{ $data->commodityCode }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">HS Code</label>
                            @if ($editableHSCode)
                                <input type="text" name="HSCode" value="{{ old('HSCode', $data->HSCode) }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->HSCode }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')">
                            @else
                                <input type="text" value="{{ $data->HSCode }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div class="col-span-2">
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Commodity Description</label>
                            @if ($editableCommodityDesc)
                                <input type="text" name="commodityDesc" value="{{ old('commodityDesc', $data->commodityDesc) }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->commodityDesc }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')">
                            @else
                                <input type="text" value="{{ $data->commodityDesc }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Status</label>
                            @if ($editableStatus)
                                <input type="text" name="Status" value="{{ old('Status', $data->Status) }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->Status }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')"
                                    required>
                            @else
                                <input type="text" value="{{ $data->Status }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Scientific Name</label>
                            @if ($editableScientificName)
                                <input type="text" name="ScientificName" value="{{ old('ScientificName', $data->ScientificName) }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->ScientificName }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')">
                            @else
                                <input type="text" value="{{ $data->ScientificName }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Agency1</label>
                            <input type="text" value="{{ $data->agency1 }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Division</label>
                            @if ($editableDivision)
                                <input type="text" name="division" value="{{ old('division', $data->division) }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->division }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')">
                            @else
                                <input type="text" value="{{ $data->division }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Agency3</label>
                            @if ($editableAgency3)
                                <input type="text" name="agency3" value="{{ old('agency3', $data->agency3) }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->agency3 }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')">
                            @else
                                <input type="text" value="{{ $data->agency3 }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Validity</label>
                            @if ($editableValidity)
                                <input type="date" name="validity" value="{{ old('validity', $data->validity ? \Carbon\Carbon::parse($data->validity)->format('Y-m-d') : '') }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->validity ? \Carbon\Carbon::parse($data->validity)->format('Y-m-d') : '' }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')">
                            @else
                                <input type="text" value="{{ $data->validity ? \Carbon\Carbon::parse($data->validity)->format('Y-m-d') : '' }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                    </div>

                    {{-- Row 4: Exporter, Country Origin, Place Source, Manufacturer --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Exporter</label>
                            @if ($editableExporter)
                                <input type="text" name="Exporter" value="{{ old('Exporter', $data->Exporter) }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->Exporter }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')">
                            @else
                                <input type="text" value="{{ $data->Exporter }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Country of Origin</label>
                            @if ($editableCO)
                                <input type="text" name="CO" value="{{ old('CO', $data->CO) }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->CO }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')">
                            @else
                                <input type="text" value="{{ $data->CO }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Place of Source</label>
                            @if ($editablePSource)
                                <input type="text" name="PSource" value="{{ old('PSource', $data->PSource) }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->PSource }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')">
                            @else
                                <input type="text" value="{{ $data->PSource }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Manufacturer</label>
                            @if ($editableManufacturer)
                                <input type="text" name="Manufacturer" value="{{ old('Manufacturer', $data->Manufacturer) }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->Manufacturer }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')">
                            @else
                                <input type="text" value="{{ $data->Manufacturer }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                    </div>

                    {{-- Row 5: LTORegNo, Validity2, Uploaded By --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">LTORegNo</label>
                            @if ($editableLTORegNo)
                                <input type="text" name="LTORegNo" value="{{ old('LTORegNo', $data->LTORegNo) }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->LTORegNo }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')">
                            @else
                                <input type="text" value="{{ $data->LTORegNo }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Validity2</label>
                            @if ($editableValidity2)
                                <input type="date" name="validity2" value="{{ old('validity2', $data->validity2 ? \Carbon\Carbon::parse($data->validity2)->format('Y-m-d') : '') }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                    data-original-value="{{ $data->validity2 ? \Carbon\Carbon::parse($data->validity2)->format('Y-m-d') : '' }}"
                                    oninput="checkEditChanges('{{ $data->ItemCode }}')">
                            @else
                                <input type="text" value="{{ $data->validity2 ? \Carbon\Carbon::parse($data->validity2)->format('Y-m-d') : '' }}"
                                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                    disabled>
                            @endif
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Uploaded By</label>
                            <input type="text" value="{{ $data->UploadedBy }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                        </div>
                    </div>

                    <div class="flex justify-end items-center gap-x-2 mt-6">
                        <button type="button"
                            class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 hover:bg-gray-50 dark:bg-neutral-800 dark:border-neutral-700 dark:text-white"
                            data-hs-overlay="#edit-item-modal-{{ $data->ItemCode }}"
                            onclick="resetEditForm('{{ $data->ItemCode }}')">
                            Cancel
                        </button>
                        <button type="submit"
                            id="save-btn-{{ $data->ItemCode }}"
                            class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-green-600 text-white hover:bg-green-700 disabled:opacity-50 disabled:pointer-events-none"
                            disabled>
                            Save
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    function checkEditChanges(itemCode) {
        const form    = document.getElementById('edit-form-' + itemCode);
        const inputs  = form.querySelectorAll('[data-original-value]');
        const saveBtn = document.getElementById('save-btn-' + itemCode);

        let hasChanges = false;
        inputs.forEach(function(input) {
            if (input.value !== input.dataset.originalValue) {
                hasChanges = true;
            }
        });

        saveBtn.disabled = !hasChanges;
    }

    function resetEditForm(itemCode) {
        const form   = document.getElementById('edit-form-' + itemCode);
        const inputs = form.querySelectorAll('[data-original-value]');

        inputs.forEach(function(input) {
            input.value = input.dataset.originalValue;
        });

        checkEditChanges(itemCode);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const itemCode = '{{ $data->ItemCode }}';
        const form     = document.getElementById('edit-form-' + itemCode);
        const modal    = document.getElementById('edit-item-modal-' + itemCode);
        const saveBtn  = document.getElementById('save-btn-' + itemCode);

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            saveBtn.disabled = true;
            saveBtn.innerHTML = '<span class="animate-spin inline-block size-4 border-[2px] border-current border-t-transparent text-white rounded-full mr-2"></span>Saving...';

            $.ajax({
                url: "{{ route('importables.update', [$data->ImpCode, $data->ItemCode]) }}",
                type: "POST",
                data: new FormData(form),
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function() {
                    window.HSOverlay.close(modal);
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { type: 'success', message: 'Item updated successfully!' }
                    }));
                    setTimeout(() => location.reload(), 1500);
                },
                error: function(xhr) {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = 'Save';

                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { type: 'error', message: xhr.responseJSON?.message || 'An error occurred.' }
                    }));
                }
            });
        });

        if (modal) {
            modal.addEventListener('close.hs.overlay', function() {
                resetEditForm(itemCode);
            });
        }

        checkEditChanges(itemCode);
    });
</script>