@props(['data'])

<button 
    type="button"
    data-hs-overlay="#duplicate-item-modal-{{ $data->ItemCode }}"
    onclick="initDuplicateForm('{{ $data->ImpCode }}', '{{ $data->agency1 }}', '{{ $data->ItemCode }}')"
    class="text-blue-600 hover:text-blue-800">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
    </svg>
</button>

<div id="duplicate-item-modal-{{ $data->ItemCode }}" class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-4xl sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white shadow-sm rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700">
            <div class="flex justify-between items-center py-3 px-6 border-b border-gray-200 dark:border-neutral-700">
                <h3 class="font-bold text-gray-800 dark:text-white">Duplicate Item</h3>
                <button type="button"
                    class="size-8 inline-flex justify-center items-center rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 dark:bg-neutral-700 dark:text-neutral-400"
                    data-hs-overlay="#duplicate-item-modal-{{ $data->ItemCode }}"
                    onclick="resetDuplicateForm('{{ $data->ItemCode }}')">
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-6 overflow-y-auto">
                <form id="duplicate-form-{{ $data->ItemCode }}" novalidate>
                    @csrf

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Imp Code</label>
                            <input type="text" value="{{ $data->ImpCode }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="ImpCode" value="{{ $data->ImpCode }}">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Item Code</label>
                            <input type="text"
                                id="generated-itemcode-{{ $data->ItemCode }}"
                                name="ItemCode"
                                readonly
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Commodity Code</label>
                            <input type="text" value="{{ $data->commodityCode }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="commodityCode" value="{{ $data->commodityCode }}">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">HS Code <span class="text-red-500">*</span></label>
                            <input type="text"
                                id="hscode-input-{{ $data->ItemCode }}"
                                name="HSCode"
                                value="{{ $data->HSCode ?? '' }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                oninput="this.value = this.value.replace(/[^0-9]/g, ''); checkDuplicateFormChanges('{{ $data->ItemCode }}')">
                            <p id="hscode-error-{{ $data->ItemCode }}" class="text-sm text-red-600 mt-1 hidden"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div class="col-span-2">
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Commodity Description <span class="text-red-500">*</span></label>
                            <input type="text"
                                id="commoditydesc-input-{{ $data->ItemCode }}"
                                name="commodityDesc"
                                value="{{ $data->commodityDesc }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                oninput="checkDuplicateFormChanges('{{ $data->ItemCode }}')">
                            <p id="commoditydesc-error-{{ $data->ItemCode }}" class="text-sm text-red-600 mt-1 hidden"></p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Status</label>
                            <input type="text" value="{{ $data->Status }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="Status" value="{{ $data->Status }}">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Scientific Name</label>
                            <input type="text" value="{{ $data->ScientificName }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="ScientificName" value="{{ $data->ScientificName }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Agency1</label>
                            <input type="text" value="{{ $data->agency1 }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="agency1" value="{{ $data->agency1 }}">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Division</label>
                            <input type="text" value="{{ $data->division }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="division" value="{{ $data->division }}">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Agency3</label>
                            <input type="text" value="{{ $data->agency3 }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="agency3" value="{{ $data->agency3 }}">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Validity</label>
                            <input type="text" value="{{ $data->validity ? \Carbon\Carbon::parse($data->validity)->format('Y-m-d') : '' }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="validity" value="{{ $data->validity }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Exporter</label>
                            <input type="text" value="{{ $data->Exporter }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="Exporter" value="{{ $data->Exporter }}">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Country Origin</label>
                            <input type="text" value="{{ $data->CO }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="CO" value="{{ $data->CO }}">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Place Source</label>
                            <input type="text" value="{{ $data->PSource }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="PSource" value="{{ $data->PSource }}">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Manufacturer</label>
                            <input type="text" value="{{ $data->Manufacturer }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="Manufacturer" value="{{ $data->Manufacturer }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">LTORegNo</label>
                            <input type="text" value="{{ $data->LTORegNo }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="LTORegNo" value="{{ $data->LTORegNo }}">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Validity2</label>
                            <input type="text" value="{{ $data->validity2 ? \Carbon\Carbon::parse($data->validity2)->format('Y-m-d') : '' }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="validity2" value="{{ $data->validity2 }}">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Uploaded By</label>
                            <input type="text" value="{{ auth()->user()->email }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="UploadedBy" value="{{ auth()->user()->email }}">
                        </div>
                    </div>

                    <input type="hidden" name="originalItemCode" value="{{ $data->ItemCode }}">
                    <input type="hidden" name="SupCode" value="{{ $data->SupCode }}">
                    <input type="hidden" name="GoodDesc1" value="{{ $data->GoodDesc1 }}">
                    <input type="hidden" name="HSCode_Tar" value="{{ $data->HSCode_Tar }}">
                    <input type="hidden" name="GTIN" value="{{ $data->GTIN }}">
                    <input type="hidden" name="ImporterTIN" value="{{ $data->ImporterTIN }}">
                    <input type="hidden" name="Tolerance" value="{{ $data->Tolerance }}">
                    <input type="hidden" name="preAlertDesc" value="{{ $data->preAlertDesc }}">
                    <input type="hidden" name="LookUpCode" value="{{ $data->LookUpCode }}">
                    <input type="hidden" name="dumy" value="{{ $data->dumy }}">
                    <input type="hidden" name="AdditionalDesc" value="{{ $data->AdditionalDesc }}">
                    <input type="hidden" name="Indcode" value="{{ $data->Indcode }}">
                    <input type="hidden" name="BpiClassification_Id" value="{{ $data->BpiClassification_Id }}">
                    <input type="hidden" name="tblImporters_GuidComb" value="{{ $data->tblImporters_GuidComb }}">
                    <input type="hidden" name="isUpdate" value="{{ $data->isUpdate }}">
                    <input type="hidden" name="Submitted" value="{{ $data->Submitted }}">
                    <input type="hidden" name="SubmittedBy" value="{{ $data->SubmittedBy }}">
                    <input type="hidden" name="Approved" value="{{ $data->Approved }}">
                    <input type="hidden" name="ApprovedBy" value="{{ $data->ApprovedBy }}">
                    <input type="hidden" name="Rejected" value="{{ $data->Rejected }}">
                    <input type="hidden" name="RejectedBy" value="{{ $data->RejectedBy }}">
                    <input type="hidden" name="RejectReason" value="{{ $data->RejectReason }}">

                    <div class="flex justify-end items-center gap-x-2 mt-6">
                        <button type="button"
                            class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 hover:bg-gray-50 dark:bg-neutral-800 dark:border-neutral-700 dark:text-white"
                            data-hs-overlay="#duplicate-item-modal-{{ $data->ItemCode }}"
                            onclick="resetDuplicateForm('{{ $data->ItemCode }}')">
                            Cancel
                        </button>
                        <button type="submit"
                            id="duplicate-save-btn-{{ $data->ItemCode }}"
                            disabled
                            class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-green-600 text-white hover:bg-green-700 disabled:opacity-50 disabled:pointer-events-none">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function checkDuplicateFormChanges(itemCode) {
        const hscodeInput = document.getElementById('hscode-input-' + itemCode);
        const descInput   = document.getElementById('commoditydesc-input-' + itemCode);
        const saveBtn     = document.getElementById('duplicate-save-btn-' + itemCode);

        const jsKey = itemCode.replace(/[^a-zA-Z0-9]/g, '_');
        const originalHSCode = window['originalHSCode_' + jsKey];
        const originalDesc   = window['originalDesc_' + jsKey];

        const hsCodeChanged = hscodeInput.value !== originalHSCode;
        const descChanged   = descInput.value !== originalDesc;

        saveBtn.disabled = !(hsCodeChanged || descChanged);
    }

    function resetDuplicateForm(itemCode) {
        const form = document.getElementById('duplicate-form-' + itemCode);
        if (form) form.reset();

        const saveBtn = document.getElementById('duplicate-save-btn-' + itemCode);
        if (saveBtn) saveBtn.disabled = true;

        const hscodeInput = document.getElementById('hscode-input-' + itemCode);
        const hscodeError = document.getElementById('hscode-error-' + itemCode);
        if (hscodeInput) hscodeInput.classList.remove('border-red-500');
        if (hscodeError) { hscodeError.textContent = ''; hscodeError.classList.add('hidden'); }

        const descInput = document.getElementById('commoditydesc-input-' + itemCode);
        const descError = document.getElementById('commoditydesc-error-' + itemCode);
        if (descInput) descInput.classList.remove('border-red-500');
        if (descError) { descError.textContent = ''; descError.classList.add('hidden'); }

        const generatedInput = document.getElementById('generated-itemcode-' + itemCode);
        if (generatedInput) generatedInput.value = '';
    }

    function initDuplicateForm(impCode, agency1, itemCode) {
        const input = document.getElementById('generated-itemcode-' + itemCode);

        fetch("{{ route('generate.itemcode') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ impCode, agency1 })
        })
        .then(r => r.json())
        .then(data => {
            input.value = data.itemCode;
            checkDuplicateFormChanges(itemCode);
        })
        .catch(err => console.error("Error Generating ItemCode:", err));
    }

    document.addEventListener('DOMContentLoaded', function () {
        const impCode  = '{{ $data->ImpCode }}';
        const itemCode = '{{ $data->ItemCode }}';
        const form     = document.getElementById('duplicate-form-' + itemCode);
        const modal    = document.getElementById('duplicate-item-modal-' + itemCode);

        const jsKey = itemCode.replace(/[^a-zA-Z0-9]/g, '_');
        window['originalHSCode_' + jsKey] = '{{ addslashes($data->HSCode ?? '') }}';
        window['originalDesc_' + jsKey]   = '{{ addslashes($data->commodityDesc) }}';

        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                const saveBtn     = document.getElementById('duplicate-save-btn-' + itemCode);
                const hscodeInput = document.getElementById('hscode-input-' + itemCode);
                const hscodeError = document.getElementById('hscode-error-' + itemCode);
                const descInput   = document.getElementById('commoditydesc-input-' + itemCode);
                const descError   = document.getElementById('commoditydesc-error-' + itemCode);

                hscodeInput.classList.remove('border-red-500');
                hscodeError.textContent = '';
                hscodeError.classList.add('hidden');
                descInput.classList.remove('border-red-500');
                descError.textContent = '';
                descError.classList.add('hidden');

                saveBtn.disabled = true;
                saveBtn.innerHTML = '<span class="animate-spin inline-block size-4 border-[2px] border-current border-t-transparent text-white rounded-full mr-2"></span>Saving...';

                $.ajax({
                    url: "{{ route('importables.store') }}",
                    type: "POST",
                    data: new FormData(form),
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function () {
                        window.HSOverlay.close(modal);
                        window.dispatchEvent(new CustomEvent('show-toast', {
                            detail: { type: 'success', message: 'Item added successfully!' }
                        }));
                        setTimeout(() => location.reload(), 1500);
                    },
                    error: function (xhr) {
                        saveBtn.disabled = false;
                        saveBtn.innerHTML = 'Save';

                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;

                            if (errors.HSCode) {
                                hscodeInput.classList.add('border-red-500');
                                hscodeError.textContent = errors.HSCode[0];
                                hscodeError.classList.remove('hidden');
                            }

                            if (errors.commodityDesc) {
                                descInput.classList.add('border-red-500');
                                descError.textContent = errors.commodityDesc[0];
                                descError.classList.remove('hidden');
                            }
                        }
                    }
                });
            });
        }

        if (modal) {
            modal.addEventListener('close.hs.overlay', function () {
                resetDuplicateForm(itemCode);
            });
        }
    });
</script>