@extends('layouts.app')
@section('title', 'VPN Users')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
    <form method="GET" class="flex flex-wrap gap-2 items-center">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari username/customer..."
               class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm w-48 focus:ring-2 focus:ring-blue-500 outline-none">
        <select name="status" class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            <option value="">Semua Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
            <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
        </select>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">Filter</button>
    </form>
    <a href="{{ route('vpn-users.create') }}" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors whitespace-nowrap">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Buat VPN User
    </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                    <th class="px-4 py-3">Username</th><th class="px-4 py-3">Customer</th><th class="px-4 py-3">Paket</th><th class="px-4 py-3">IP</th><th class="px-4 py-3">Expired</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($vpnUsers as $vu)
                <tr class="border-b border-gray-100 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/30">
                    <td class="px-4 py-3"><a href="{{ route('vpn-users.show', $vu) }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">{{ $vu->username }}</a></td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $vu->customer->name }}</td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $vu->package->name }}</td>
                    <td class="px-4 py-3 font-mono text-xs text-gray-600 dark:text-gray-400">{{ $vu->assigned_ip }}</td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $vu->expired_at?->format('d M Y') ?? '-' }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$vu->status" /></td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1">
                            @if($vu->status === 'active')
                            <form method="POST" action="{{ route('vpn-users.suspend', $vu) }}" x-data @submit.prevent="if(confirm('Suspend VPN user ini?')) $el.submit()">
                                @csrf
                                <button type="submit" class="text-xs bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 px-2 py-1 rounded hover:bg-yellow-200" title="Suspend">Suspend</button>
                            </form>
                            @elseif($vu->status === 'suspended' || $vu->status === 'expired')
                            <form method="POST" action="{{ route('vpn-users.unsuspend', $vu) }}">
                                @csrf
                                <button type="submit" class="text-xs bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 px-2 py-1 rounded hover:bg-green-200">Unsuspend</button>
                            </form>
                            @endif
                            <form method="POST" action="{{ route('vpn-users.destroy', $vu) }}" x-data @submit.prevent="if(confirm('Hapus VPN user ini?')) $el.submit()">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-500 hover:text-red-600 dark:text-gray-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">Belum ada VPN user.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($vpnUsers->hasPages())
    <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $vpnUsers->links() }}</div>
    @endif
</div>
@endsection
