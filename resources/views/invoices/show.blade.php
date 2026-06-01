@extends('layouts.app')
@section('title', 'Detail Invoice')

@section('content')
<div class="space-y-6">
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800 dark:text-white">{{ $invoice->invoice_number }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Customer: <a href="{{ route('customers.show', $invoice->customer) }}" class="text-blue-600 dark:text-blue-400 hover:underline">{{ $invoice->customer->name }}</a></p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <x-status-badge :status="$invoice->status" />
                @if($invoice->status === 'unpaid' || $invoice->status === 'overdue')
                <form method="POST" action="{{ route('invoices.mark-paid', $invoice) }}">@csrf
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-sm">Tandai Lunas</button>
                </form>
                <form method="POST" action="{{ route('invoices.cancel', $invoice) }}" x-data @submit.prevent="if(confirm('Batalkan invoice ini?')) $el.submit()">@csrf
                    <button type="submit" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1.5 rounded-lg text-sm">Cancel</button>
                </form>
                @endif
                @if($invoice->status === 'paid')
                <form method="POST" action="{{ route('invoices.mark-unpaid', $invoice) }}">@csrf
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-lg text-sm">Tandai Belum Lunas</button>
                </form>
                @endif
                {{-- WhatsApp --}}
                @if($invoice->customer->phone)
                <div x-data class="relative inline-block">
                    <button @click="$refs.waMenu2.classList.toggle('hidden')" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-sm">WhatsApp</button>
                    <div x-ref="waMenu2" class="hidden absolute right-0 mt-1 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg shadow-lg py-1 z-10 w-40">
                        @foreach(['h7' => 'H-7', 'h3' => 'H-3', 'h1' => 'H-1', 'expired' => 'Expired'] as $type => $label)
                        <button @click="fetch('{{ route('whatsapp.invoice-reminder', [$invoice, $type]) }}').then(r=>r.json()).then(d=>window.open(d.url,'_blank'))"
                                class="block w-full text-left px-3 py-1.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">Reminder {{ $label }}</button>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm mb-4">
            <div><span class="text-gray-500 dark:text-gray-400">Paket:</span> <span class="text-gray-800 dark:text-gray-200">{{ $invoice->package->name }}</span></div>
            @if($invoice->vpnUser)
            <div><span class="text-gray-500 dark:text-gray-400">VPN User:</span> <a href="{{ route('vpn-users.show', $invoice->vpnUser) }}" class="text-blue-600 dark:text-blue-400 hover:underline">{{ $invoice->vpnUser->username }}</a></div>
            @endif
            <div><span class="text-gray-500 dark:text-gray-400">Due Date:</span> <span class="text-gray-800 dark:text-gray-200">{{ $invoice->due_date->format('d M Y') }}</span></div>
            @if($invoice->paid_at)<div><span class="text-gray-500 dark:text-gray-400">Paid At:</span> <span class="text-gray-800 dark:text-gray-200">{{ $invoice->paid_at->format('d M Y H:i') }}</span></div>@endif
        </div>

        <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4">
            <table class="w-full text-sm">
                <tr><td class="py-1 text-gray-500 dark:text-gray-400">Subtotal</td><td class="py-1 text-right text-gray-800 dark:text-gray-200">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td></tr>
                <tr><td class="py-1 text-gray-500 dark:text-gray-400">Setup Fee</td><td class="py-1 text-right text-gray-800 dark:text-gray-200">Rp {{ number_format($invoice->setup_fee, 0, ',', '.') }}</td></tr>
                <tr><td class="py-1 text-gray-500 dark:text-gray-400">Discount</td><td class="py-1 text-right text-red-600 dark:text-red-400">- Rp {{ number_format($invoice->discount, 0, ',', '.') }}</td></tr>
                <tr class="border-t border-gray-200 dark:border-gray-700 font-bold"><td class="py-2 text-gray-800 dark:text-white">Total</td><td class="py-2 text-right text-gray-800 dark:text-white">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td></tr>
            </table>
        </div>
        @if($invoice->notes)<p class="mt-3 text-sm text-gray-600 dark:text-gray-400"><strong>Catatan:</strong> {{ $invoice->notes }}</p>@endif
    </div>

    {{-- Upload Payment Proof --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-sm font-semibold text-gray-800 dark:text-white mb-3">Bukti Pembayaran</h3>

        @if($invoice->paymentProofs->count())
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
            @foreach($invoice->paymentProofs as $proof)
            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-2">
                @if(str_starts_with($proof->file_type, 'image'))
                <img src="{{ asset('storage/' . $proof->file_path) }}" alt="{{ $proof->file_name }}" class="w-full h-32 object-cover rounded">
                @else
                <div class="w-full h-32 bg-gray-100 dark:bg-gray-700 rounded flex items-center justify-center">
                    <span class="text-xs text-gray-500 dark:text-gray-400">PDF</span>
                </div>
                @endif
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 truncate">{{ $proof->file_name }}</p>
            </div>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('invoices.upload-proof', $invoice) }}" enctype="multipart/form-data" class="flex items-end gap-3">
            @csrf
            <div class="flex-1">
                <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf" required
                       class="w-full text-sm text-gray-600 dark:text-gray-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700 dark:file:bg-blue-900/30 dark:file:text-blue-300 hover:file:bg-blue-100">
                @error('proof_file')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors whitespace-nowrap">Upload</button>
        </form>
    </div>
</div>
@endsection
