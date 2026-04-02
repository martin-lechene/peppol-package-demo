<?php

namespace App\Http\Controllers;

use PeppolPackage\EInvoices\Facades\Invoice;
use PeppolPackage\EInvoices\Models\Invoice as InvoiceModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemoController extends Controller
{
    /**
     * Generate a new invoice based on demo inputs
     */
    public function generate(Request $request)
    {
        try {
            DB::beginTransaction();

            // Create Invoice Model
            $invoice = InvoiceModel::create([
                'organization_id' => 1,
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'issue_date' => now(),
                'due_date' => now()->addDays(30),
                'currency' => 'EUR',
                'type' => 'ORIGINAL',
                'format' => 'PEPPOL_BIS',
                'sender_siret' => $request->input('sender_siret', 'BE0123456789'),
                'recipient_siret' => $request->input('recipient_siret', 'BE0987654321'),
                'status' => 'DRAFT',
            ]);

            // Add Line Items
            // In a real app we would loop through $request->input('items')
            // For demo, we add a sample item
            $invoice->lineItems()->create([
                'description' => 'Professional Services (Demo)',
                'quantity' => 1,
                'unit' => 'HOUR',
                'unit_price' => 1500.00,
                'tax_category' => 'VAT',
                'tax_percent' => 20,
            ]);

            // Calculate Totals (Package Logic)
            $invoice->calculateTotals();

            // Generate XML (Package Logic)
            $xml = Invoice::generate($invoice, format: 'PEPPOL_BIS');

            // Save XML
            $invoice->update([
                'xml_content' => $xml,
                'status' => 'VALIDATED' // Auto-validated by generation success in this demo
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'amount_total' => number_format($invoice->amount_total, 2) . ' €',
                'xml_preview' => $xml,
                'logs' => [
                    "[INFO] Invoice {$invoice->invoice_number} created.",
                    "[INFO] Totals calculated: {$invoice->amount_total} EUR.",
                    "[SUCCESS] PEPPOL BIS 3.0 XML generated successfully."
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'logs' => ["[ERROR] Generation failed: " . $e->getMessage()]
            ], 500);
        }
    }

    /**
     * transmit the invoice
     */
    public function transmit(Request $request)
    {
        $invoiceId = $request->input('invoice_id');
        $invoice = InvoiceModel::find($invoiceId);

        if (!$invoice) {
            return response()->json(['success' => false, 'error' => 'Invoice not found'], 404);
        }

        try {
            // Simulate Transmission delay
            sleep(1);

            // Call Package Transmitter
            $result = Invoice::transmit($invoice);

            if ($result->success) {
                $invoice->recordTransmission([
                    'type' => 'SEND',
                    'gateway' => 'PEPPOL',
                    'status' => 'SUCCESS',
                    'response_code' => 200,
                    'document_id' => 'DOC-' . uniqid()
                ]);

                return response()->json([
                    'success' => true,
                    'status' => 'SENT',
                    'logs' => [
                        "[INFO] Connecting to PEPPOL Access Point...",
                        "[INFO] Authenticating...",
                        "[SUCCESS] Document transmitted! ID: " . $invoice->transmissions()->latest()->first()->document_id
                    ]
                ]);
            } else {
                $msg = $result->message ?? 'Transmission failed';

                return response()->json([
                    'success' => false,
                    'error' => $msg,
                    'logs' => ['[ERROR] '.$msg],
                ], 502);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'logs' => ["[ERROR] Transmission exception: " . $e->getMessage()]
            ], 500);
        }
    }
}
