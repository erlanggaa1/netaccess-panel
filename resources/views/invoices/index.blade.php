@extends('layouts.app')
@section('title', 'Invoices')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
    <form method="GET" class="flex flex-wrap gap-2 items-center">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari invoice/customer..."
               class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm w-48 focus:ring-2 focus:ring-blue-500 outline-none">
        <select name="status" class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            <option value="">Semua Status</option>
            @foreach(['unpaid','paid','overdue','cancelled'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">Filter</button>
    </form>
    <a href="{{ route('invoices.create') }}" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors whitespace-nowrap">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Buat Invoice
    </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                    <th class="px-4 py-3">No Invoice</th><th class="px-4 py-3">Customer</th><th class="px-4 py-3">Paket</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Due Date</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($invoices as $inv)
                <tr class="border-b border-gray-100 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/30">
                    <td class="px-4 py-3"><a href="{{ route('invoices.show', $inv) }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">{{ $inv->invoice_number }}</a></td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $inv->customer->name }}</td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $inv->package->name }}</td>
                    <td class="px-4 py-3 text-gray-800 dark:text-gray-200 font-medium">Rp {{ number_format($inv->total, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $inv->due_date->format('d M Y') }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$inv->status" /></td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1">
                            @if($inv->status === 'unpaid' || $inv->status === 'overdue')
                            <form method="POST" action="{{ route('invoices.mark-paid', $inv) }}">@csrf
                                <button type="submit" class="text-xs bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 px-2 py-1 rounded hover:bg-green-200">Paid</button>
                            </form>
                            @endif
                            @if($inv->status === 'paid')
                            <form method="POST" action="{{ route('invoices.mark-unpaid', $inv) }}">@csrf
                                <button type="submit" class="text-xs bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 px-2 py-1 rounded hover:bg-yellow-200">Unpaid</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">Belum ada invoice.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices->hasPages())
    <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $invoices->links() }}</div>
    @endif
</div>
@endsection
