<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Playground — Peppol demo</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <!-- Tailwind via CDN for simplicity in demo -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            900: '#0c4a6e',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .step-active {
            @apply border-brand-600 text-brand-600;
        }

        .step-completed {
            @apply border-green-500 text-green-500;
        }

        .step-inactive {
            @apply border-gray-300 text-gray-400;
        }

        /* Terminal effect */
        .terminal-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .terminal-scroll::-webkit-scrollbar-track {
            background: #1a1a1a;
        }

        .terminal-scroll::-webkit-scrollbar-thumb {
            background: #333;
            border-radius: 3px;
        }
    </style>
</head>

<body class="h-full bg-gray-50 text-gray-900 font-sans antialiased selection:bg-brand-500 selection:text-white">

    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="bg-brand-600 text-white p-1.5 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-gray-900">Peppol <span
                            class="text-brand-600">E-Facture</span> <span class="text-gray-500 font-normal text-sm">(démo BE)</span></span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ url('/') }}"
                        class="text-sm font-medium text-brand-600 hover:text-brand-800">Accueil</a>
                    <a href="https://github.com/martin-lechene/peppol-package-laravel" target="_blank" rel="noopener"
                        class="text-sm font-medium text-gray-500 hover:text-gray-900">Package</a>
                    <a href="https://packagist.org/packages/peppol-package/laravel-peppol-invoices" target="_blank" rel="noopener"
                        class="text-sm font-medium text-gray-500 hover:text-gray-900">Packagist</a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-10 flex gap-8">

            <!-- Left Panel: Wizard -->
            <div class="w-full lg:w-2/3 space-y-8">

                <!-- Progress Steps -->
                <nav aria-label="Progress">
                    <ol role="list" class="flex items-center">
                        <li class="relative pr-8 sm:pr-20">
                            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                <div class="h-0.5 w-full bg-gray-200"></div>
                            </div>
                            <a href="#"
                                class="relative flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 hover:bg-brand-900">
                                <svg class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor"
                                    aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-5a.75.75 0 011.06-1.06l3.894 4.326 7.476-9.836a.75.75 0 011.052-.143z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span class="absolute -bottom-8 text-xs font-medium text-brand-600">Setup</span>
                            </a>
                        </li>
                        <li class="relative px-8 sm:px-20">
                            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                <div class="h-0.5 w-full bg-gray-200" id="line-2"></div>
                            </div>
                            <a href="#" id="step-2-indicator"
                                class="relative flex h-8 w-8 items-center justify-center rounded-full bg-white border-2 border-brand-600 hover:border-gray-400">
                                <span class="h-2.5 w-2.5 rounded-full bg-brand-600" aria-hidden="true"></span>
                                <span class="absolute -bottom-8 text-xs font-medium text-brand-600">Invoice</span>
                            </a>
                        </li>
                        <li class="relative pl-8 sm:pl-20">
                            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                <div class="h-0.5 w-full bg-gray-200" id="line-3"></div>
                            </div>
                            <a href="#" id="step-3-indicator"
                                class="relative flex h-8 w-8 items-center justify-center rounded-full bg-white border-2 border-gray-300 hover:border-gray-400">
                                <span class="h-2.5 w-2.5 rounded-full bg-transparent group-hover:bg-gray-300"
                                    aria-hidden="true"></span>
                                <span class="absolute -bottom-8 text-xs font-medium text-gray-500">Transmit</span>
                            </a>
                        </li>
                    </ol>
                </nav>

                <!-- Step 1: Configuration (Hidden, assumed pre-filled for demo speed) -->

                <!-- Step 2: Invoice Details -->
                <div id="step-invoice" class="bg-white shadow rounded-lg p-6 border border-gray-100">
                    <div class="border-b border-gray-200 pb-4 mb-6">
                        <h2 class="text-lg font-medium leading-6 text-gray-900">Create New Invoice</h2>
                        <p class="mt-1 text-sm text-gray-500">Fill in the details for your Peppol-compliant invoice.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label class="block text-sm font-medium text-gray-700">Émetteur — n° TVA ou entreprise (BE)</label>
                            <input type="text" id="sender_siret" value="BE0123456789"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm p-2 border"
                                readonly>
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-sm font-medium text-gray-700">Destinataire — n° TVA ou entreprise (BE)</label>
                            <input type="text" id="recipient_siret" value="BE0987654321"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm p-2 border">
                        </div>

                        <div class="sm:col-span-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Line Items</label>
                            <div class="bg-gray-50 p-4 rounded-md border border-gray-200">
                                <div class="flex gap-4 mb-2 font-medium text-xs text-gray-500">
                                    <span class="w-1/2">Description</span>
                                    <span class="w-20">Qty</span>
                                    <span class="w-24">Price</span>
                                    <span class="w-20">Total</span>
                                </div>
                                <div class="flex gap-4 items-center">
                                    <input type="text" value="Professional Services (Demo)"
                                        class="block w-1/2 rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm p-2 border">
                                    <input type="number" value="1"
                                        class="block w-20 rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm p-2 border">
                                    <input type="number" value="1500.00"
                                        class="block w-24 rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm p-2 border">
                                    <span class="w-20 text-sm font-medium text-gray-700">1500.00 €</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button onclick="runGeneration()" id="btn-generate"
                            class="inline-flex justify-center rounded-md border border-transparent bg-brand-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
                            Generate & Validate XML
                        </button>
                    </div>
                </div>

                <!-- Step 3: Result Preview (Hidden initially) -->
                <div id="step-preview" class="hidden bg-white shadow rounded-lg p-6 border border-gray-100">
                    <div class="border-b border-gray-200 pb-4 mb-6 flex justify-between items-center">
                        <div>
                            <h2 class="text-lg font-medium leading-6 text-gray-900">Invoice Generated</h2>
                            <p class="mt-1 text-sm text-green-600 font-medium">Validation Passed (Peppol BIS 3.0)</p>
                        </div>
                        <span id="invoice-id-display"
                            class="inline-flex items-center rounded-full bg-green-100 px-3 py-0.5 text-sm font-medium text-green-800">
                            INV-0000
                        </span>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">XML Content (Preview)</label>
                        <div class="relative">
                            <pre id="xml-content"
                                class="bg-gray-900 text-gray-100 p-4 rounded-md text-xs font-mono overflow-auto h-64 terminal-scroll"></pre>
                            <div class="absolute top-2 right-2 flex gap-2">
                                <span class="bg-gray-700 text-white text-[10px] px-2 py-1 rounded">XML</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between items-center border-t border-gray-200 pt-6">
                        <button onclick="resetDemo()" class="text-sm text-gray-500 hover:text-gray-900">
                            Reset
                        </button>
                        <button onclick="runTransmission()" id="btn-transmit"
                            class="inline-flex justify-center rounded-md border border-transparent bg-green-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            Transmit to Peppol Network
                        </button>
                    </div>
                </div>

                <!-- Step 4: Success state -->
                <div id="step-success"
                    class="hidden bg-white shadow rounded-lg p-6 border border-gray-100 text-center py-12">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-green-100 mb-4">
                        <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Transmission Successful</h3>
                    <p class="mt-2 text-sm text-gray-500">The invoice has been successfully sent to the recipient via
                        the Peppol network. You can download the delivery receipt below.</p>
                    <div class="mt-6">
                        <button onclick="resetDemo()"
                            class="inline-flex justify-center rounded-md border border-transparent bg-brand-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
                            Create Another Invoice
                        </button>
                    </div>
                </div>

            </div>

            <!-- Right Panel: System Log -->
            <div class="w-full lg:w-1/3">
                <div
                    class="bg-gray-900 rounded-lg shadow-lg overflow-hidden border border-gray-700 h-[600px] flex flex-col">
                    <div class="bg-gray-800 px-4 py-2 border-b border-gray-700 flex items-center justify-between">
                        <span class="text-xs font-mono text-gray-400">System Logs</span>
                        <div class="flex space-x-1.5">
                            <div class="w-2.5 h-2.5 rounded-full bg-red-500"></div>
                            <div class="w-2.5 h-2.5 rounded-full bg-yellow-500"></div>
                            <div class="w-2.5 h-2.5 rounded-full bg-green-500"></div>
                        </div>
                    </div>
                    <div id="terminal-out"
                        class="p-4 font-mono text-xs text-green-400 space-y-2 overflow-y-auto flex-grow terminal-scroll">
                        <div class="opacity-50">> System initialized.</div>
                        <div class="opacity-50">> Waiting for user input...</div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- Logic -->
    <script>
        let currentInvoiceId = null;

        function log(msg, type = 'info') {
            const term = document.getElementById('terminal-out');
            const div = document.createElement('div');

            // Timestamp
            const time = new Date().toLocaleTimeString('fr-FR', { hour12: false });

            let colorClass = 'text-green-400';
            if (type === 'error') colorClass = 'text-red-400';
            // if (type === 'warn') colorClass = 'text-yellow-400';

            div.className = `${colorClass} animate-pulse`;
            div.innerHTML = `<span class="opacity-50">[${time}]</span> ${msg}`;

            // Remove pulse from previous
            Array.from(term.children).forEach(c => c.classList.remove('animate-pulse'));

            term.appendChild(div);
            term.scrollTop = term.scrollHeight;
        }

        async function runGeneration() {
            const btn = document.getElementById('btn-generate');
            const data = {
                sender_siret: document.getElementById('sender_siret').value,
                recipient_siret: document.getElementById('recipient_siret').value,
            };

            log('> Starting invoice generation process...');
            log('> Validating inputs...');

            btn.disabled = true;
            btn.innerHTML = `<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...`;

            try {
                const response = await fetch('{{ route('demo.generate') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify(data)
                });

                const res = await response.json();

                if (res.success) {
                    currentInvoiceId = res.invoice_id;

                    // Logs
                    res.logs.forEach(l => log(l));

                    // Update UI
                    document.getElementById('step-invoice').classList.add('hidden');
                    document.getElementById('step-preview').classList.remove('hidden');

                    document.getElementById('invoice-id-display').textContent = res.invoice_number;
                    document.getElementById('xml-content').textContent = res.xml_preview;

                    // Update stepper
                    document.getElementById('step-2-indicator').classList.remove('bg-white', 'border-brand-600', 'text-brand-600');
                    document.getElementById('step-2-indicator').classList.add('bg-brand-600', 'border-brand-600', 'text-white');
                    document.getElementById('line-2').classList.replace('bg-gray-200', 'bg-brand-600');

                } else {
                    log(res.error || 'Unknown error occurred', 'error');
                    if (res.logs) res.logs.forEach(l => log(l, 'error'));
                    alert('Error: ' + res.error);
                }

            } catch (e) {
                log('Network/Server Error: ' + e.message, 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Generate & Validate XML';
            }
        }

        async function runTransmission() {
            if (!currentInvoiceId) return;

            const btn = document.getElementById('btn-transmit');
            log('> Initiating transmission sequence...');

            btn.disabled = true;
            btn.innerHTML = `<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Sending...`;

            try {
                const response = await fetch('{{ route('demo.transmit') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ invoice_id: currentInvoiceId })
                });

                const res = await response.json();

                if (res.success) {
                    res.logs.forEach(l => log(l));

                    document.getElementById('step-preview').classList.add('hidden');
                    document.getElementById('step-success').classList.remove('hidden');

                    // Update stepper
                    document.getElementById('step-3-indicator').classList.remove('bg-white', 'border-gray-300', 'text-gray-500');
                    document.getElementById('step-3-indicator').classList.add('bg-brand-600', 'border-brand-600', 'text-white');
                    document.getElementById('line-3').classList.replace('bg-gray-200', 'bg-brand-600');

                } else {
                    log(res.error || 'Transmission failed', 'error');
                    if (res.logs) res.logs.forEach(l => log(l, 'error'));
                }

            } catch (e) {
                log('Transmission Error: ' + e.message, 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Transmit to Peppol Network';
            }
        }

        function resetDemo() {
            window.location.reload();
        }
    </script>
</body>

</html>