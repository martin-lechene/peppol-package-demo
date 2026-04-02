<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    return view('home');
});

Route::get('/playground', function () {
    return view('playground');
})->name('playground');

Route::get('/demo/status', function () {
    $tables = [
        'invoices' => Schema::hasTable('invoices'),
        'invoice_line_items' => Schema::hasTable('invoice_line_items'),
        'invoice_transmissions' => Schema::hasTable('invoice_transmissions'),
    ];

    return response()->json([
        'ok' => class_exists(\PeppolPackage\EInvoices\InvoiceManager::class)
            && ($tables['invoices'] ?? false),
        'checks' => [
            'php_version' => PHP_VERSION,
            'package_invoice_manager' => class_exists(\PeppolPackage\EInvoices\InvoiceManager::class),
            'package_facade' => class_exists(\PeppolPackage\EInvoices\Facades\Invoice::class),
            'database_tables' => $tables,
        ],
        'missing_for_production_peppol' => [
            'Certified Access Point (AP) contract and API credentials (e.g. e-invoice.be, Doccle, Billit).',
            'Map E_INVOICES_TX_MODE=http + your AP\'s real URL/body format (package sends raw UBL XML POST; many APs use JSON or AS4 instead).',
            'Webhook routes for AP delivery / status callbacks (MLR, transport acknowledgements).',
            'Full EN16931 / Peppol BIS 3.0 ruleset validation (XSD + Schematron / official test suite).',
            'Party legal name, full address, payment means, detailed VAT breakdown (cac:TaxTotal), allowances/charges.',
            'Signature / archive policy if legally required (long-term archiving, non-repudiation).',
            'Organization onboarding: register participant ID with SMP/SML via your AP provider.',
        ],
    ]);
});

Route::post('/demo/generate', [\App\Http\Controllers\DemoController::class, 'generate'])->name('demo.generate');
Route::post('/demo/transmit', [\App\Http\Controllers\DemoController::class, 'transmit'])->name('demo.transmit');
