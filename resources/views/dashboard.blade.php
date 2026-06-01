@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
{{-- Stats Cards --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-blue-100 dark:from-blue-900/30 to-transparent rounded-bl-full"></div>
        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center mb-3">
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Customer</p>
        <p class="text-3xl font-bold text-gray-800 dark:text-white mt-1">{{ $stats['total_customers'] }}</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-emerald-100 dark:from-emerald-900/30 to-transparent rounded-bl-full"></div>
        <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center mb-3">
            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Customer Aktif</p>
        <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ $stats['active_customers'] }}</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-red-100 dark:from-red-900/30 to-transparent rounded-bl-full"></div>
        <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center mb-3">
            <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Customer Expired</p>
        <p class="text-3xl font-bold text-red-600 dark:text-red-400 mt-1">{{ $stats['expired_customers'] }}</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-amber-100 dark:from-amber-900/30 to-transparent rounded-bl-full"></div>
        <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center mb-3">
            <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
        </div>
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Suspended</p>
        <p class="text-3xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ $stats['suspended_customers'] }}</p>
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-violet-100 dark:from-violet-900/30 to-transparent rounded-bl-full"></div>
        <div class="w-10 h-10 bg-violet-100 dark:bg-violet-900/30 rounded-xl flex items-center justify-center mb-3">
            <svg class="w-5 h-5 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total VPN User</p>
        <p class="text-3xl font-bold text-gray-800 dark:text-white mt-1">{{ $stats['total_vpn_users'] }}</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-cyan-100 dark:from-cyan-900/30 to-transparent rounded-bl-full"></div>
        <div class="w-10 h-10 bg-cyan-100 dark:bg-cyan-900/30 rounded-xl flex items-center justify-center mb-3">
            <svg class="w-5 h-5 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">VPN Aktif</p>
        <p class="text-3xl font-bold text-cyan-600 dark:text-cyan-400 mt-1">{{ $stats['active_vpn_users'] }}</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-orange-100 dark:from-orange-900/30 to-transparent rounded-bl-full"></div>
        <div class="w-10 h-10 bg-orange-100 dark:bg-orange-900/30 rounded-xl flex items-center justify-center mb-3">
            <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
        </div>
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Invoice Unpaid</p>
        <p class="text-3xl font-bold text-orange-600 dark:text-orange-400 mt-1">{{ $stats['unpaid_invoices'] }}</p>
    </div>
    <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl p-5 relative overflow-hidden shadow-lg shadow-indigo-500/20">
        <div class="absolute top-0 right-0 w-20 h-20 bg-white/10 rounded-bl-full"></div>
        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center mb-3">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <p class="text-xs font-medium text-white/70">Revenue Bulan Ini</p>
        <p class="text-2xl font-bold text-white mt-1">Rp {{ number_format($stats['revenue_this_month'], 0, ',', '.') }}</p>
    </div>
</div>

{{-- Server Status --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-4">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">CPU Usage</p>
            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $serverStatus['cpu']['percentage'] > 80 ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' : 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400' }}">{{ $serverStatus['cpu']['percentage'] }}%</span>
        </div>
        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2.5 rounded-full transition-all" style="width: {{ min($serverStatus['cpu']['percentage'], 100) }}%"></div>
        </div>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-4">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">RAM Usage</p>
            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $serverStatus['ram']['percentage'] > 80 ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' }}">{{ $serverStatus['ram']['percentage'] }}%</span>
        </div>
        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
            <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 h-2.5 rounded-full transition-all" style="width: {{ min($serverStatus['ram']['percentage'], 100) }}%"></div>
        </div>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-4">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Disk Usage</p>
            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $serverStatus['disk']['percentage'] > 80 ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' : 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400' }}">{{ $serverStatus['disk']['percentage'] }}%</span>
        </div>
        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
            <div class="bg-gradient-to-r from-amber-500 to-amber-600 h-2.5 rounded-full transition-all" style="width: {{ min($serverStatus['disk']['percentage'], 100) }}%"></div>
        </div>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-4">
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-2">Uptime</p>
        <p class="text-sm font-bold text-gray-800 dark:text-white">{{ $serverStatus['uptime'] }}</p>
    </div>
</div>

{{-- Tables --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Expiring Soon --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200 dark:border-gray-700 flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>
            <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Expired Dalam 7 Hari</h3>
        </div>
        <div class="overflow-x-auto">
            @if($expiringCustomers->isEmpty())
                <p class="p-4 text-sm text-gray-500 dark:text-gray-400">Tidak ada data.</p>
            @else
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-gray-900/50">
                    <th class="px-5 py-2.5 font-medium">Customer</th><th class="px-5 py-2.5 font-medium">Expired</th><th class="px-5 py-2.5 font-medium">Status</th>
                </tr></thead>
                <tbody>
                @foreach($expiringCustomers as $vu)
                <tr class="border-b border-gray-100 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <td class="px-5 py-2.5 text-gray-800 dark:text-gray-200">{{ $vu->customer->name }}</td>
                    <td class="px-5 py-2.5 text-gray-600 dark:text-gray-400">{{ $vu->expired_at->format('d M Y') }}</td>
                    <td class="px-5 py-2.5"><x-status-badge :status="$vu->status" /></td>
                </tr>
                @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

    {{-- Unpaid Invoices --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200 dark:border-gray-700 flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></div>
            <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Invoice Belum Dibayar</h3>
        </div>
        <div class="overflow-x-auto">
            @if($unpaidInvoices->isEmpty())
                <p class="p-4 text-sm text-gray-500 dark:text-gray-400">Tidak ada data.</p>
            @else
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-gray-900/50">
                    <th class="px-5 py-2.5 font-medium">Invoice</th><th class="px-5 py-2.5 font-medium">Customer</th><th class="px-5 py-2.5 font-medium">Total</th><th class="px-5 py-2.5 font-medium">Status</th>
                </tr></thead>
                <tbody>
                @foreach($unpaidInvoices as $inv)
                <tr class="border-b border-gray-100 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <td class="px-5 py-2.5 text-gray-800 dark:text-gray-200">{{ $inv->invoice_number }}</td>
                    <td class="px-5 py-2.5 text-gray-600 dark:text-gray-400">{{ $inv->customer->name }}</td>
                    <td class="px-5 py-2.5 font-medium text-gray-800 dark:text-gray-200">Rp {{ number_format($inv->total, 0, ',', '.') }}</td>
                    <td class="px-5 py-2.5"><x-status-badge :status="$inv->status" /></td>
                </tr>
                @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

    {{-- Recent VPN Users --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200 dark:border-gray-700 flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-cyan-500"></div>
            <h3 class="text-sm font-semibold text-gray-800 dark:text-white">VPN User Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            @if($recentVpnUsers->isEmpty())
                <p class="p-4 text-sm text-gray-500 dark:text-gray-400">Tidak ada data.</p>
            @else
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-gray-900/50">
                    <th class="px-5 py-2.5 font-medium">Username</th><th class="px-5 py-2.5 font-medium">Customer</th><th class="px-5 py-2.5 font-medium">Status</th>
                </tr></thead>
                <tbody>
                @foreach($recentVpnUsers as $vu)
                <tr class="border-b border-gray-100 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <td class="px-5 py-2.5 text-gray-800 dark:text-gray-200 font-mono text-xs">{{ $vu->username }}</td>
                    <td class="px-5 py-2.5 text-gray-600 dark:text-gray-400">{{ $vu->customer->name }}</td>
                    <td class="px-5 py-2.5"><x-status-badge :status="$vu->status" /></td>
                </tr>
                @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

    {{-- Activity Logs --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200 dark:border-gray-700 flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-violet-500"></div>
            <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Log Aktivitas Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            @if($recentLogs->isEmpty())
                <p class="p-4 text-sm text-gray-500 dark:text-gray-400">Tidak ada data.</p>
            @else
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-gray-900/50">
                    <th class="px-5 py-2.5 font-medium">Waktu</th><th class="px-5 py-2.5 font-medium">Action</th><th class="px-5 py-2.5 font-medium">Deskripsi</th>
                </tr></thead>
                <tbody>
                @foreach($recentLogs as $log)
                <tr class="border-b border-gray-100 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <td class="px-5 py-2.5 text-gray-500 dark:text-gray-400 whitespace-nowrap text-xs">{{ $log->created_at->format('d/m H:i') }}</td>
                    <td class="px-5 py-2.5"><span class="px-2 py-0.5 text-xs font-medium rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400">{{ $log->action }}</span></td>
                    <td class="px-5 py-2.5 text-gray-600 dark:text-gray-400 truncate max-w-[200px]">{{ $log->description }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>
@endsection
