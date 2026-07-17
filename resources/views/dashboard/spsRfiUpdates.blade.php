<x-layouts.app>

    <div class="relative z-10 mx-auto p-6 bg-gray-50 rounded-lg mb-10" x-data="appData(
        {{ json_encode($recentCswLogs) }},
        {{ json_encode($recentPortLogs) }},
        {{ json_encode($recentReopeningLogs) }},
        {{ json_encode($recentRfiLogs) }}
    )" x-cloak>

        {{-- MODE SELECTOR --}}
        <div class="mb-6 flex border border-gray-200 rounded-lg overflow-hidden bg-gray-50 w-fit">
            <button @click.prevent="mode = 'update'; actionType = ''; resetSearchOnly()" 
                    :class="mode === 'update' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600'" 
                    class="px-4 py-2 text-sm font-medium transition-colors cursor-pointer">
                Select Update Type
            </button>
            <button @click.prevent="mode = 'view_logs'; actionType = 'view_logs'; resetSearchOnly()" 
                    :class="mode === 'view_logs' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600'" 
                    class="px-4 py-2 text-sm font-medium transition-colors cursor-pointer">
                View Logs
            </button>
        </div>

        {{-- ACTION DROPDOWN (Only for 'update' mode) --}}
        <div class="mb-6" x-show="mode === 'update'" x-transition>
            <label class="block text-gray-700 font-medium mb-2">Select Action</label>
            <select x-model="actionType" @change="handleDropdownChange()" class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500 font-medium">
                <option value="">Please Select</option>
                <option value="destination">Change Final Destination</option>
                <option value="port">SPS Change of Port</option>
                <option value="reopening">SPS Reopening</option>
                <option value="rfi">RFI Untagging</option>
            </select>
        </div>

        {{-- SEARCH BAR (visible after dropdown selected, hidden in view_logs mode) --}}
        <div x-show="actionType !== '' && mode !== 'view_logs'" x-transition
            class="mb-6 p-4 bg-white shadow rounded-md gap-4 flex flex-col sm:flex-row">
            <div class="flex flex-col">
                <label class="text-gray-700 font-medium mb-1">
                    <span x-text="(actionType === 'rfi') ? 'Search RFI No' : ((actionType === 'view_logs') ? 'Search SPS or RFI No' : 'Search SPS/Application No')"></span>
                </label>
                <input type="text" x-model="SPSNo" placeholder="Enter Application No"
                    class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="gap-2 mt-6 flex flex-col sm:flex-row">
                <button @click.prevent="searchApplication()" :disabled="isSearching"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed">

                    <!-- Loading Spinner -->
                    <svg x-show="isSearching" class="animate-spin w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z">
                        </path>
                    </svg>

                    <!-- Ship Icon (hidden while loading) -->
                    <x-icon x-show="!isSearching" icon="ship" class="w-5 h-5 text-white" />

                    <span x-text="isSearching ? 'Searching...' : 'Search'"></span>
                </button>

                <button @click.prevent="clearSearch()" :disabled="isSearching"
                    class="px-6 py-2 bg-gray-300 text-gray-700 rounded-md border border-gray-400 hover:bg-gray-400 hover:text-white disabled:opacity-60 disabled:cursor-not-allowed">
                    Clear
                </button>
            </div>
        </div>

        {{-- DETAILS + FORM (visible after search, hidden if just viewing logs) --}}
        <div x-show="recordLoaded && actionType !== 'view_logs'" x-transition class="bg-white shadow-md rounded-md p-6 space-y-6">

            {{-- Dynamic Header --}}
            <h2 class="text-xl font-semibold mb-4"
                x-text="{
            'destination': 'Change Final Destination Details',
            'port': 'SPS Change of Port',
            'reopening': 'SPS Reopening',
            'rfi': 'RFI Untagging'
        }[actionType]">
            </h2>

            {{-- Details Section --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div x-show="actionType!='rfi'">
                    <label class="text-gray-600 font-semibold">SPS Status</label>
                    <input type="text" x-model="data.Status" readonly
                        class="w-full px-4 py-2 border bg-gray-100 rounded-md">
                </div>

                <div x-show="actionType==='rfi'">
                    <label class="text-gray-600 font-semibold">Current Status</label>
                    <input type="text" x-model="data.RFIStatus" readonly
                        class="w-full px-4 py-2 border bg-gray-100 rounded-md">
                </div>

                <div x-show="actionType!='rfi'">
                    <label class="text-gray-600 font-semibold">Importer</label>
                    <input type="text" x-model="data.CompanyName" readonly
                        class="w-full px-4 py-2 border bg-gray-100 rounded-md">
                </div>

                <div x-show="actionType==='destination'">
                    <label class="text-gray-600 font-semibold">Current CSW</label>
                    <input type="text" x-model="data.CSW" readonly
                        class="w-full px-4 py-2 border bg-gray-100 rounded-md">
                </div>

                <div x-show="actionType==='destination'">
                    <label class="text-gray-600 font-semibold">Current Final Destination</label>
                    <input type="text" x-model="data.FDest" readonly
                        class="w-full px-4 py-2 border bg-gray-100 rounded-md">
                </div>

                <div x-show="actionType==='reopening'">
                    <label class="text-gray-600 font-semibold">Tagged as Use By</label>
                    <input type="text" x-model="data.CPCOTaggedBy" readonly
                        class="w-full px-4 py-2 border bg-gray-100 rounded-md">
                </div>

                <div x-show="actionType==='reopening'">
                    <label class="text-gray-600 font-semibold">Tagged as Use Date</label>
                    <input type="text" x-model="data.CPCOTaggedDate" readonly
                        class="w-full px-4 py-2 border bg-gray-100 rounded-md">
                </div>

                <div x-show="actionType==='port'">
                    <label class="text-gray-600 font-semibold">Current Port</label>
                    <input type="text" x-model="data.Tport" readonly
                        class="w-full px-4 py-2 border bg-gray-100 rounded-md">
                </div>

            </div>

            {{-- Update Form --}}
            <form @submit.prevent="updateForm" class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">

                @csrf
                <input type="hidden" name="SPSNo" :value="data.IPNo">
                <input type="hidden" name="ICNum" :value="data.ICNum">
                <input type="hidden" name="action_type" :value="actionType">

                <div x-show="actionType==='destination'" x-transition>
                    <label class="block text-gray-700 font-medium mb-2">New CSW<span class="text-red-500"> *</span></label>
                    <select name="new_csw" id="new_csw" :disabled="actionType !== 'destination'"
                        class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Warehouse</option>
                        <template x-for="csw in csws" :key="csw.AccrdNo">
                            <option :value="csw.AccrdNo" x-text="csw.AccrdNo"></option>
                        </template>
                    </select>
                </div>

                {{-- <div x-show="actionType==='csw'" x-transition>
                <label class="block text-gray-700 font-medium mb-2">New Final Destination</label>
                <input type="text" name="new_destination" class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500">
            </div> --}}

                <div x-show="actionType==='port'" x-transition>
                    <label class="block text-gray-700 font-medium mb-2">New Port<span class="text-red-500"> *</span></label>
                    <select name="new_port" id="new_port" :disabled="actionType !== 'port'"
                        class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500">
                        <option value="">Select New Port</option>
                        <template x-for="port in NewPort" :key="port.cuo_cod">
                            <option :value="port.cuo_cod" x-text="port.cuo_cod"></option>
                        </template>
                    </select>
                </div>

                <div x-show="actionType==='reopening'" x-transition>
                    <label class="block text-gray-700 font-medium mb-2">New Status<span class="text-red-500"> *</span></label>
                    <select name="new_status" id="new_status" :disabled="actionType !== 'reopening'"
                        class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500">
                        <option value="">Select New Status</option>
                        {{-- <option value="P">Pending</option> --}}
                        <option value="A">Approved</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Requestor<span class="text-red-500"> *</span></label>
                    <input type="text" name="requestor"
                        class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500" >
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Requested Date<span class="text-red-500"> *</span></label>
                    <input type="date" name="requested_date"
                        class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500" >
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Editor<span class="text-red-500"> *</span></label>
                    <input type="text" name="editor" value="{{ auth()->user()->name }}" readonly
                        class="w-full px-4 py-2 border bg-gray-100 rounded-md focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="col-span-1 md:col-span-2 flex justify-end">
                    <button type="submit" :disabled="isUpdating"
                        class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 flex items-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed">
                        <svg x-show="isUpdating" class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span x-text="isUpdating ? 'Updating...' : 'Update'"></span>
                    </button>
                </div>

            </form>

        </div>


        {{-- UPDATE LOGS SECTION --}}
        <div x-show="actionType === 'view_logs'" x-transition class="mt-4 bg-white shadow-md rounded-md p-6">
            <div class="border-b border-gray-200 pb-4 mb-4 flex flex-col gap-3">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">
                        <span x-text="recordLoaded ? 'Update History for SPS No: ' + (data.IPNo || SPSNo) : 'Recent Update Logs'"></span>
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        <span x-text="recordLoaded ? 'Showing historical logs filtered for this application.' : 'Showing the 10 most recent updates across all applications.'"></span>
                    </p>
                </div>
                
                {{-- Tabs navigation --}}
                <div class="overflow-x-auto">
                    <div class="flex border border-gray-200 rounded-lg overflow-hidden bg-gray-50 w-fit">
                        <button id="tab-btn-csw" onclick="showTab('csw')"
                                class="tab-btn px-4 py-2 text-sm font-medium transition-colors cursor-pointer whitespace-nowrap bg-blue-600 text-white">
                            Final Destination
                        </button>
                        <button id="tab-btn-port" onclick="showTab('port')"
                                class="tab-btn px-4 py-2 text-sm font-medium transition-colors cursor-pointer whitespace-nowrap text-gray-600 hover:bg-gray-100">
                            Change of Port
                        </button>
                        <button id="tab-btn-reopening" onclick="showTab('reopening')"
                                class="tab-btn px-4 py-2 text-sm font-medium transition-colors cursor-pointer whitespace-nowrap text-gray-600 hover:bg-gray-100">
                            SPS Reopening
                        </button>
                        <button id="tab-btn-rfi" onclick="showTab('rfi')"
                                class="tab-btn px-4 py-2 text-sm font-medium transition-colors cursor-pointer whitespace-nowrap text-gray-600 hover:bg-gray-100">
                            RFI Untagging
                        </button>
                    </div>
                </div>
            </div>

            {{-- CSW Logs Table (DataTable) --}}
            <div id="tab-csw" class="overflow-x-auto">
                <table id="cswLogsTable" class="w-full" style="width:100%">
                    <thead>
                        <tr>
                            <th>SPS No</th>
                            <th>Requestor</th>
                            <th>Request Date</th>
                            <th>Edited By</th>
                            <th>Edit Date</th>
                            <th>Old CSW</th>
                            <th>New CSW</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

            {{-- Port Logs Table (DataTable) --}}
            <div id="tab-port" class="overflow-x-auto" style="display:none">
                <table id="portLogsTable" class="w-full" style="width:100%">
                    <thead>
                        <tr>
                            <th>SPS No</th>
                            <th>Requestor</th>
                            <th>Request Date</th>
                            <th>Edited By</th>
                            <th>Edit Date</th>
                            <th>From Port</th>
                            <th>To Port</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

            {{-- Reopening Logs Table (DataTable) --}}
            <div id="tab-reopening" class="overflow-x-auto" style="display:none">
                <table id="reopeningLogsTable" class="w-full" style="width:100%">
                    <thead>
                        <tr>
                            <th>SPS No</th>
                            <th>Requestor</th>
                            <th>Request Date</th>
                            <th>Edited By</th>
                            <th>Edit Date</th>
                            <th>From Status</th>
                            <th>To Status</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

            {{-- RFI Logs Table (DataTable) --}}
            <div id="tab-rfi" class="overflow-x-auto" style="display:none">
                <table id="rfiLogsTable" class="w-full" style="width:100%">
                    <thead>
                        <tr>
                            <th>IC Num</th>
                            <th>Requestor</th>
                            <th>Request Date</th>
                            <th>Edited By</th>
                            <th>Edit Date</th>
                            <th>Old Status</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function showTab(tab) {
            ['csw', 'port', 'reopening', 'rfi'].forEach(t => {
                document.getElementById('tab-' + t).style.display = t === tab ? '' : 'none';
                const btn = document.getElementById('tab-btn-' + t);
                btn.classList.toggle('bg-blue-600', t === tab);
                btn.classList.toggle('text-white', t === tab);
                btn.classList.toggle('text-gray-600', t !== tab);
            });
            setTimeout(() => dtInstances[tab]?.columns.adjust().draw(false), 60);
        }

        const dtInstances = { csw: null, port: null, reopening: null, rfi: null };

        function formatDate(d) {
            if (!d) return '–';
            const dt = new Date(d);
            return isNaN(dt) ? (d || '–') : dt.toLocaleDateString('en-US', {
                year: 'numeric', month: 'short', day: 'numeric',
                hour: '2-digit', minute: '2-digit', hour12: true
            });
        }

        function formatDateOnly(d) {
            if (!d) return '–';
            const dt = new Date(d);
            return isNaN(dt) ? (d || '–') : dt.toLocaleDateString('en-US', {
                year: 'numeric', month: 'short', day: 'numeric'
            });
        }

        function badge(text, color) {
            if (!text) return '<span style="color:#9ca3af">–</span>';
            const styles = {
                red:   'background:#fef2f2;color:#b91c1c',
                green: 'background:#f0fdf4;color:#15803d',
            };
            return `<span style="display:inline-flex;align-items:center;padding:2px 10px;border-radius:6px;font-size:11px;font-weight:600;${styles[color]}">${text}</span>`;
        }

        const dtCommon = {
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            autoWidth: false,
            order: [[4, 'desc']],
        };

        function initDataTables(csw = [], port = [], reopening = [], rfi = []) {
            Object.values(dtInstances).forEach(t => { try { t?.destroy(); } catch(e){} });

            dtInstances.csw = new DataTable('#cswLogsTable', {
                ...dtCommon,
                data: csw,
                columns: [
                    { data: 'SPSNo',       defaultContent: '–' },
                    { data: 'Requestor',   defaultContent: '–' },
                    { data: 'RequestDate', defaultContent: '–', render: formatDateOnly },
                    { data: 'EditBy',      defaultContent: '–' },
                    { data: 'EditDate',    defaultContent: '–', render: formatDate },
                    { data: 'OldCSW',      defaultContent: '–', render: d => badge(d, 'red') },
                    { data: 'NewCSW',      defaultContent: '–', render: d => badge(d, 'green') },
                ],
                language: { emptyTable: 'No final destination change logs found.', lengthMenu: 'Show _MENU_ records' }
            });

            dtInstances.port = new DataTable('#portLogsTable', {
                ...dtCommon,
                data: port,
                columns: [
                    { data: 'SPSNo',       defaultContent: '–' },
                    { data: 'Requestor',   defaultContent: '–' },
                    { data: 'RequestDate', defaultContent: '–', render: formatDateOnly },
                    { data: 'EditBy',      defaultContent: '–' },
                    { data: 'EditDate',    defaultContent: '–', render: formatDate },
                    { data: 'FromPort',    defaultContent: '–', render: d => badge(d, 'red') },
                    { data: 'ToPort',      defaultContent: '–', render: d => badge(d, 'green') },
                ],
                language: { emptyTable: 'No port change logs found.', lengthMenu: 'Show _MENU_ records' }
            });

            dtInstances.reopening = new DataTable('#reopeningLogsTable', {
                ...dtCommon,
                data: reopening,
                columns: [
                    { data: 'Ipno',        defaultContent: '–' },
                    { data: 'Requestor',   defaultContent: '–' },
                    { data: 'RequestDate', defaultContent: '–', render: formatDateOnly },
                    { data: 'EditBy',      defaultContent: '–' },
                    { data: 'EditDate',    defaultContent: '–', render: formatDate },
                    { data: 'FromStatus',  defaultContent: '–', render: d => badge(d, 'red') },
                    { data: 'ToStatus',    defaultContent: '–', render: d => badge(d, 'green') },
                ],
                language: { emptyTable: 'No SPS reopening logs found.', lengthMenu: 'Show _MENU_ records' }
            });

            dtInstances.rfi = new DataTable('#rfiLogsTable', {
                ...dtCommon,
                data: rfi,
                columns: [
                    { data: 'ICNum',       defaultContent: '–' },
                    { data: 'Requestor',   defaultContent: '–' },
                    { data: 'RequestDate', defaultContent: '–', render: formatDateOnly },
                    { data: 'EditBy',      defaultContent: '–' },
                    { data: 'EditDate',    defaultContent: '–', render: formatDate },
                    { data: 'OldPrstat',     defaultContent: '–', render: d => badge(d, 'red') },
                ],
                language: { emptyTable: 'No RFI untagging logs found.', lengthMenu: 'Show _MENU_ records' }
            });
        }

        function reloadTable(type, data) {
            if (dtInstances[type]) dtInstances[type].clear().rows.add(data).draw();
        }

        function appData(initialCswLogs = [], initialPortLogs = [], initialReopeningLogs = [], initialRfiLogs = []) {
            return {
                mode: 'update', // 'update' or 'view_logs'
                actionType: '',
                SPSNo: '',
                recordLoaded: false,
                data: {},
                csws: [],
                NewPort: [],
                isSearching: false,
                isUpdating: false,

                cswLogs: initialCswLogs,
                portLogs: initialPortLogs,
                reopeningLogs: initialReopeningLogs,
                rfiLogs: initialRfiLogs,

                initialCswLogs: initialCswLogs,
                initialPortLogs: initialPortLogs,
                initialReopeningLogs: initialReopeningLogs,
                initialRfiLogs: initialRfiLogs,

                init() {
                    this.$nextTick(() => {
                        initDataTables(this.cswLogs, this.portLogs, this.reopeningLogs, this.rfiLogs);
                    });
                },

                handleDropdownChange() {
                    this.resetSearchOnly();
                },

                async searchApplication() {
                    if (!this.SPSNo) return;

                    this.isSearching = true;

                    try {
                        const response = await fetch("{{ route('sps.rfi.search') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                SPSNo: this.SPSNo,
                                actionType: this.actionType
                            })
                        });
                        const result = await response.json();

                        if (result.data) {
                            this.data = result.data;
                            this.csws = result.csws || [];
                            this.NewPort = result.NewPort || [];
                            this.cswLogs = result.cswLogs || [];
                            this.portLogs = result.portLogs || [];
                            this.reopeningLogs = result.reopeningLogs || [];
                            this.rfiLogs = result.rfiLogs || [];
                            this.recordLoaded = true;
                            // Reload DataTables with filtered data
                            reloadTable('csw',       this.cswLogs);
                            reloadTable('port',      this.portLogs);
                            reloadTable('reopening', this.reopeningLogs);
                            reloadTable('rfi',       this.rfiLogs);
                        } else {
                            throw new Error('No record found');
                        }
                    } catch (e) {
                        Swal.fire({ icon: 'error', title: 'Not Found', text: e.message, timer: 2000, showConfirmButton: false });
                        this.recordLoaded = false;
                    } finally {
                        this.isSearching = false;
                    }
                },

                resetSearchOnly() {
                    this.SPSNo = '';
                    this.recordLoaded = false;
                    this.data = {};
                    this.csws = [];
                    this.NewPort = [];
                    this.cswLogs = this.initialCswLogs;
                    this.portLogs = this.initialPortLogs;
                    this.reopeningLogs = this.initialReopeningLogs;
                    this.rfiLogs = this.initialRfiLogs;
                    // Reload DataTables back to initial data
                    reloadTable('csw',       this.initialCswLogs);
                    reloadTable('port',      this.initialPortLogs);
                    reloadTable('reopening', this.initialReopeningLogs);
                    reloadTable('rfi',       this.initialRfiLogs);
                },

                clearSearch() {
                    this.resetSearchOnly();
                    if (this.mode === 'update') {
                        this.actionType = '';
                    } else {
                        this.actionType = 'view_logs';
                    }
                },

                async updateForm(event) {
                    const form = event.target;
                    const formData = new FormData(form);

                    // Ensure action_type is explicitly set in formData
                    formData.set('action_type', this.actionType);

                    const needsCsw    = this.actionType === 'destination';
                    const needsPort   = this.actionType === 'port';
                    const needsStatus = this.actionType === 'reopening';

                    if (!needsCsw) formData.delete('new_csw');
                    if (!needsPort) formData.delete('new_port');
                    if (!needsStatus) formData.delete('new_status');

                    if (needsCsw) {
                        const newCsw = formData.get('new_csw');
                        if (!newCsw) {
                            return Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select a New CSW.', confirmButtonColor: '#3085d6' });
                        }
                        if (newCsw === this.data.CSW) {
                            return Swal.fire({ icon: 'warning', title: 'Validation Error', text: 'The New CSW cannot be the same as the Current CSW.', confirmButtonColor: '#3085d6' });
                        }
                    }
                    if (needsPort && !formData.get('new_port')) {
                        return Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select a New Port.', confirmButtonColor: '#3085d6' });
                    }
                    if (needsStatus && !formData.get('new_status')) {
                        return Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select a New Status.', confirmButtonColor: '#3085d6' });
                    }
                    if (!formData.get('requestor')?.trim()) {
                        return Swal.fire({ icon: 'warning', title: 'Required', text: 'Please enter a Requestor.', confirmButtonColor: '#3085d6' });
                    }
                    if (!formData.get('requested_date')) {
                        return Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select a Requested Date.', confirmButtonColor: '#3085d6' });
                    }

                    try {
                        this.isUpdating = true;
                        const response = await fetch("{{ route('sps.rfi.update') }}", {
                            method: "POST",
                            headers: {
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: formData
                        });
                        
                        const result = await response.json();
                        
                        if (!response.ok) {
                            let errorMsg = 'Failed to update';
                            if (result.errors) {
                                errorMsg = Object.values(result.errors).flat().join('\n');
                            } else if (result.error) {
                                errorMsg = result.error;
                            } else if (result.message) {
                                errorMsg = result.message;
                            }
                            throw new Error(errorMsg);
                        }

                        await Swal.fire({ icon: 'success', title: 'Success', text: result.success || 'Updated successfully', timer: 1500, showConfirmButton: false });
                        window.location.reload();

                    } catch (e) {
                        Swal.fire({ icon: 'error', title: 'Error', text: e.message || 'Failed to update', confirmButtonColor: '#3085d6' });
                    } finally {
                        this.isUpdating = false;
                    }
                }
            }
        }
    </script>

</x-layouts.app>
