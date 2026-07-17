@props(['data'])

<button 
    type="button"
    data-hs-overlay="#replicate-item-modal-{{ $data->ItemCode }}"
    onclick="initReplicateForm('{{ $data->ImpCode }}', '{{ $data->agency1 }}', '{{ $data->ItemCode }}', '{{ $data->ImporterTIN }}')"
    class="text-green-600 hover:text-green-800">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.786a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" />
    </svg>
</button>

<div id="replicate-item-modal-{{ $data->ItemCode }}" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-4xl sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white shadow-sm rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700">
            <div class="flex justify-between items-center py-3 px-6 border-b border-gray-200 dark:border-neutral-700">
                <h3 class="font-bold text-gray-800 dark:text-white">Replicate Item to Indentor</h3>
                <button type="button"
                    class="size-8 inline-flex justify-center items-center rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 dark:bg-neutral-700 dark:text-neutral-400"
                    data-hs-overlay="#replicate-item-modal-{{ $data->ItemCode }}"
                    onclick="resetReplicateForm('{{ $data->ItemCode }}')">
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-6 overflow-y-auto">

                <!-- Error message -->
                <div id="replicate-error-{{ $data->ItemCode }}" class="hidden mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <p id="replicate-error-msg-{{ $data->ItemCode }}" class="text-sm text-red-600"></p>
                </div>

                <form id="replicate-form-{{ $data->ItemCode }}" novalidate>
                    @csrf

                    <!-- Fetching of Indentor Code: Hidden -->
                    <div class="flex items-center gap-3 mb-5 p-3 bg-green-50 border border-green-200 rounded-lg text-sm hidden">
                        <div class="text-center">
                            <p class="text-xs text-gray-500 mb-1">From (Importer)</p>
                            <span class="font-semibold text-gray-800">{{ $data->ImpCode }}</span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 text-green-500 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                        <div class="text-center">
                            <p class="text-xs text-gray-500 mb-1">To (Indentor)</p>
                            <span id="replicate-indcode-display-{{ $data->ItemCode }}" class="font-semibold text-green-700">—</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Imp Code</label>
                            <input type="text"
                                id="replicate-impcode-display-{{ $data->ItemCode }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" id="replicate-impcode-{{ $data->ItemCode }}" name="ImpCode">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Item Code</label>
                            <input type="text"
                                id="replicate-itemcode-{{ $data->ItemCode }}"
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
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">HS Code</label>
                            <input type="text" value="{{ $data->HSCode }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="HSCode" value="{{ $data->HSCode }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div class="col-span-2">
                            <label class="block text-xs font-medium mb-1 text-gray-700 dark:text-white">Commodity Description</label>
                            <input type="text" value="{{ $data->commodityDesc }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="commodityDesc" value="{{ $data->commodityDesc }}">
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
                            <input type="text"
                                id="replicate-ltaregno-input-{{ $data->ItemCode }}"
                                name="LTORegNo"
                                value="{{ $data->LTORegNo }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm focus:border-green-500 focus:ring-green-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400"
                                oninput="checkReplicateFormChanges('{{ $data->ItemCode }}')">
                            <p id="replicate-ltaregno-error-{{ $data->ItemCode }}" class="text-sm text-red-600 mt-1 hidden"></p>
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
                            <input type="text" value="{{ $data->UploadedBy }}"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm bg-gray-100 cursor-not-allowed dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-400"
                                disabled>
                            <input type="hidden" name="UploadedBy" value="{{ $data->UploadedBy }}">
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
                            data-hs-overlay="#replicate-item-modal-{{ $data->ItemCode }}"
                            onclick="resetReplicateForm('{{ $data->ItemCode }}')">
                            Cancel
                        </button>
                        <button type="submit"
                            id="replicate-save-btn-{{ $data->ItemCode }}"
                            disabled
                            class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-green-600 text-white hover:bg-green-700 disabled:opacity-50 disabled:pointer-events-none">
                            Replicate
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function checkReplicateFormChanges(itemCode) {
        // const ltoInput   = document.getElementById('replicate-ltaregno-input-' + itemCode);
        // const saveBtn    = document.getElementById('replicate-save-btn-' + itemCode);
        // const impCodeSet = !!document.getElementById('replicate-impcode-' + itemCode).value;

        // const jsKey = itemCode.replace(/[^a-zA-Z0-9]/g, '_');
        // const originalLTO = window['replicateOriginalLTO_' + jsKey];

        // saveBtn.disabled = !(impCodeSet && ltoInput.value !== originalLTO);
        const saveBtn    = document.getElementById('replicate-save-btn-' + itemCode);
        const impCodeSet = !!document.getElementById('replicate-impcode-' + itemCode).value;

        saveBtn.disabled = !impCodeSet;
    }

    function resetReplicateForm(itemCode) {
        const form = document.getElementById('replicate-form-' + itemCode);
        if (form) form.reset();

        const saveBtn = document.getElementById('replicate-save-btn-' + itemCode);
         if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.innerHTML = 'Replicate'; // restore label after submit
        }

        const impCodeHidden  = document.getElementById('replicate-impcode-' + itemCode);
        const impCodeDisplay = document.getElementById('replicate-impcode-display-' + itemCode);
        const itemCodeInput  = document.getElementById('replicate-itemcode-' + itemCode);
        if (impCodeHidden)  impCodeHidden.value  = '';
        if (impCodeDisplay) impCodeDisplay.value = '';
        if (itemCodeInput)  itemCodeInput.value  = '';

        const ltoInput = document.getElementById('replicate-ltaregno-input-' + itemCode);
        const ltoError = document.getElementById('replicate-ltaregno-error-' + itemCode);
        if (ltoInput) ltoInput.classList.remove('border-red-500');
        if (ltoError) { ltoError.textContent = ''; ltoError.classList.add('hidden'); }

        const errorBanner = document.getElementById('replicate-error-' + itemCode);
        if (errorBanner) errorBanner.classList.add('hidden');
    }

    function initReplicateForm(impCode, agency1, itemCode, importerTIN) {
        const errorBanner    = document.getElementById('replicate-error-' + itemCode);
        const errorMsg       = document.getElementById('replicate-error-msg-' + itemCode);
        const impCodeHidden  = document.getElementById('replicate-impcode-' + itemCode);
        const impCodeDisplay = document.getElementById('replicate-impcode-display-' + itemCode);
        const itemCodeInput  = document.getElementById('replicate-itemcode-' + itemCode);
        const indcodeDisplay = document.getElementById('replicate-indcode-display-' + itemCode);
        const saveBtn        = document.getElementById('replicate-save-btn-' + itemCode);

        errorBanner.classList.add('hidden');
        saveBtn.disabled = true;

        fetch("{{ route('importables.indentor.lookup') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ tin: importerTIN })
        })
        .then(r => r.json())
        .then(indentorData => {
            if (!indentorData.indCode) {
                throw new Error('No Indentor record found for this TIN.');
            }

            const newImpCode = indentorData.indCode;

            indcodeDisplay.textContent   = newImpCode;
            impCodeHidden.value          = newImpCode;
            impCodeDisplay.value         = newImpCode;

            return fetch("{{ route('generate.itemcode') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ impCode: newImpCode, agency1: agency1 })
            });
        })
        .then(r => r.json())
        .then(codeData => {
            itemCodeInput.value = codeData.itemCode;
            checkReplicateFormChanges(itemCode);
        })
        .catch(err => {
            errorBanner.classList.remove('hidden');
            errorMsg.textContent = err.message || 'Failed to initialize replication. Please try again.';
            console.error('Replicate init error:', err);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const itemCode = '{{ $data->ItemCode }}';
        const form     = document.getElementById('replicate-form-' + itemCode);
        const modal    = document.getElementById('replicate-item-modal-' + itemCode);

        const jsKey = itemCode.replace(/[^a-zA-Z0-9]/g, '_');
        window['replicateOriginalLTO_' + jsKey] = '{{ addslashes($data->LTORegNo ?? '') }}';

        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                const saveBtn  = document.getElementById('replicate-save-btn-' + itemCode);
                const ltoInput = document.getElementById('replicate-ltaregno-input-' + itemCode);
                const ltoError = document.getElementById('replicate-ltaregno-error-' + itemCode);

                ltoInput.classList.remove('border-red-500');
                ltoError.textContent = '';
                ltoError.classList.add('hidden');

                saveBtn.disabled = true;
                saveBtn.innerHTML = '<span class="animate-spin inline-block size-4 border-[2px] border-current border-t-transparent text-white rounded-full mr-2"></span>Replicating...';

                $.ajax({
                    url: "{{ route('importables.replicate', [$data->ImpCode, $data->ItemCode]) }}",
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
                            detail: { type: 'success', message: 'Item replicated successfully!' }
                        }));
                        // setTimeout(() => location.reload(), 1500);
                    },
                    error: function (xhr) {
                        saveBtn.disabled = false;
                        saveBtn.innerHTML = 'Replicate';

                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            const errors = xhr.responseJSON.errors;
                            if (errors.LTORegNo) {
                                ltoInput.classList.add('border-red-500');
                                ltoError.textContent = errors.LTORegNo[0];
                                ltoError.classList.remove('hidden');
                            }
                        } else {
                            const errorBanner = document.getElementById('replicate-error-' + itemCode);
                            const errorMsgEl  = document.getElementById('replicate-error-msg-' + itemCode);
                            errorBanner.classList.remove('hidden');
                            errorMsgEl.textContent = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        }
                    }
                });
            });
        }

        if (modal) {
            modal.addEventListener('close.hs.overlay', function () {
                resetReplicateForm(itemCode);
            });
        }
    });
</script>