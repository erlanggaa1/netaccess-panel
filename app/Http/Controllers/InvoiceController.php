<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Package;
use App\Models\PaymentProof;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('customer', 'package', 'vpnUser');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $packages = Package::where('is_active', true)->orderBy('name')->get();
        return view('invoices.create', compact('customers', 'packages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'package_id' => 'required|exists:packages,id',
            'vpn_user_id' => 'nullable|exists:vpn_users,id',
            'subtotal' => 'required|numeric|min:0',
            'setup_fee' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'due_date' => 'required|date',
            'notes' => 'nullable|string|max:2000',
        ]);

        $subtotal = $validated['subtotal'];
        $setupFee = $validated['setup_fee'] ?? 0;
        $discount = $validated['discount'] ?? 0;

        $invoice = Invoice::create([
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'customer_id' => $validated['customer_id'],
            'package_id' => $validated['package_id'],
            'vpn_user_id' => $validated['vpn_user_id'] ?? null,
            'subtotal' => $subtotal,
            'setup_fee' => $setupFee,
            'discount' => $discount,
            'total' => $subtotal + $setupFee - $discount,
            'status' => 'unpaid',
            'due_date' => $validated['due_date'],
            'notes' => $validated['notes'] ?? null,
        ]);

        ActivityLog::log('create_invoice', "Created invoice: {$invoice->invoice_number}");

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Invoice berhasil dibuat.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('customer', 'package', 'vpnUser', 'paymentProofs');
        return view('invoices.show', compact('invoice'));
    }

    public function markPaid(Invoice $invoice)
    {
        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        // Auto-activate/extend VPN if linked
        if ($invoice->vpnUser) {
            $vpnUser = $invoice->vpnUser;
            $package = $invoice->package;

            $currentExpiry = $vpnUser->expired_at;
            $newExpiry = ($currentExpiry && $currentExpiry->isFuture())
                ? $currentExpiry->addDays($package->duration_days)
                : now()->addDays($package->duration_days);

            $vpnUser->update([
                'status' => 'active',
                'expired_at' => $newExpiry,
            ]);

            $wgService = app(\App\Services\WireGuardService::class);
            $wgService->unsuspendPeer($vpnUser);
        }

        ActivityLog::log('invoice_paid', "Invoice marked as paid: {$invoice->invoice_number}");

        return back()->with('success', 'Invoice berhasil ditandai lunas.');
    }

    public function markUnpaid(Invoice $invoice)
    {
        $invoice->update([
            'status' => 'unpaid',
            'paid_at' => null,
        ]);

        ActivityLog::log('invoice_unpaid', "Invoice marked as unpaid: {$invoice->invoice_number}");

        return back()->with('success', 'Invoice ditandai belum lunas.');
    }

    public function cancel(Invoice $invoice)
    {
        $invoice->update(['status' => 'cancelled']);
        ActivityLog::log('invoice_cancelled', "Invoice cancelled: {$invoice->invoice_number}");

        return back()->with('success', 'Invoice dibatalkan.');
    }

    public function uploadProof(Request $request, Invoice $invoice)
    {
        $request->validate([
            'proof_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'notes' => 'nullable|string|max:500',
        ]);

        $file = $request->file('proof_file');
        $path = $file->store('payment-proofs', 'public');

        PaymentProof::create([
            'invoice_id' => $invoice->id,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_type' => $file->getClientMimeType(),
            'notes' => $request->notes,
        ]);

        ActivityLog::log('upload_payment_proof', "Payment proof uploaded for: {$invoice->invoice_number}");

        return back()->with('success', 'Bukti pembayaran berhasil diupload.');
    }

    public function destroy(Invoice $invoice)
    {
        $number = $invoice->invoice_number;
        $invoice->delete();
        ActivityLog::log('delete_invoice', "Deleted invoice: {$number}");

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice berhasil dihapus.');
    }
}
