@extends('layouts.app')
@section('title', 'Detail VPN User')

@section('content')
<div class="space-y-6">
    {{-- VPN User Info --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800 dark:text-white">{{ $vpnUser->username }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Customer: <a href="{{ route('customers.show', $vpnUser->customer) }}" class="text-blue-600 dark:text-blue-400 hover:underline">{{ $vpnUser->customer->name }}</a></p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <x-status-badge :status="$vpnUser->status" />
                @if($vpnUser->status === 'active')
                <form method="POST" action="{{ route('vpn-users.suspend', $vpnUser) }}" x-data @submit.prevent="if(confirm('Suspend VPN user ini?')) $el.submit()">
                    @csrf
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-lg text-sm">Suspend</button>
                </form>
                @else
                <form method="POST" action="{{ route('vpn-users.unsuspend', $vpnUser) }}">@csrf
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-sm">Unsuspend</button>
                </form>
                @endif
                <a href="{{ route('vpn-users.download-config', $vpnUser) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-sm">Download .conf</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div><span class="text-gray-500 dark:text-gray-400">Paket:</span> <span class="text-gray-800 dark:text-gray-200">{{ $vpnUser->package->name }}</span></div>
            <div><span class="text-gray-500 dark:text-gray-400">IP:</span> <span class="font-mono text-gray-800 dark:text-gray-200">{{ $vpnUser->assigned_ip }}</span></div>
            <div><span class="text-gray-500 dark:text-gray-400">DNS:</span> <span class="text-gray-800 dark:text-gray-200">{{ $vpnUser->dns }}</span></div>
            <div><span class="text-gray-500 dark:text-gray-400">Endpoint:</span> <span class="text-gray-800 dark:text-gray-200">{{ $vpnUser->endpoint }}</span></div>
            <div><span class="text-gray-500 dark:text-gray-400">Allowed IPs:</span> <span class="text-gray-800 dark:text-gray-200">{{ $vpnUser->allowed_ips }}</span></div>
            <div><span class="text-gray-500 dark:text-gray-400">Mulai:</span> <span class="text-gray-800 dark:text-gray-200">{{ $vpnUser->started_at?->format('d M Y H:i') ?? '-' }}</span></div>
            <div><span class="text-gray-500 dark:text-gray-400">Expired:</span> <span class="text-gray-800 dark:text-gray-200 {{ $vpnUser->isExpired() ? 'text-red-600 dark:text-red-400 font-bold' : '' }}">{{ $vpnUser->expired_at?->format('d M Y H:i') ?? '-' }}</span></div>
            <div><span class="text-gray-500 dark:text-gray-400">Sisa:</span> <span class="text-gray-800 dark:text-gray-200">{{ $vpnUser->daysUntilExpiry() !== null ? $vpnUser->daysUntilExpiry() . ' hari' : '-' }}</span></div>
        </div>
    </div>

    {{-- Extend --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-sm font-semibold text-gray-800 dark:text-white mb-3">Perpanjang Masa Aktif</h3>
        <form method="POST" action="{{ route('vpn-users.extend', $vpnUser) }}" class="flex items-end gap-3">
            @csrf
            <div>
                <label class="block text-sm text-gray-600 dark:text-gray-400 mb-1">Jumlah Hari</label>
                <input type="number" name="days" value="30" min="1" max="365" required
                       class="w-32 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">Perpanjang</button>
        </form>
    </div>

    {{-- Config & QR --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-800 dark:text-white mb-3">WireGuard Config</h3>
            <pre class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 text-xs font-mono text-gray-700 dark:text-gray-300 overflow-x-auto">{{ $config }}</pre>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-semibold text-gray-800 dark:text-white mb-3">QR Code</h3>
            <div class="flex justify-center bg-white p-4 rounded-lg">
                {!! QrCode::size(250)->generate($config) !!}
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 text-center">Scan QR code ini menggunakan WireGuard app.</p>
        </div>
    </div>

    {{-- Keys (admin only) --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6" x-data="{ showKeys: false }">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-semibold text-gray-800 dark:text-white">WireGuard Keys</h3>
            <button @click="showKeys = !showKeys" class="text-xs text-blue-600 dark:text-blue-400 hover:underline" x-text="showKeys ? 'Sembunyikan' : 'Tampilkan'"></button>
        </div>
        <div x-show="showKeys" x-cloak class="space-y-2 text-sm">
            <div><span class="text-gray-500 dark:text-gray-400">Public Key:</span> <code class="bg-gray-100 dark:bg-gray-900 px-2 py-0.5 rounded text-xs font-mono text-gray-700 dark:text-gray-300 break-all">{{ $vpnUser->public_key }}</code></div>
            <div><span class="text-gray-500 dark:text-gray-400">Private Key:</span> <code class="bg-gray-100 dark:bg-gray-900 px-2 py-0.5 rounded text-xs font-mono text-gray-700 dark:text-gray-300 break-all">{{ $vpnUser->private_key }}</code></div>
            <div><span class="text-gray-500 dark:text-gray-400">Preshared Key:</span> <code class="bg-gray-100 dark:bg-gray-900 px-2 py-0.5 rounded text-xs font-mono text-gray-700 dark:text-gray-300 break-all">{{ $vpnUser->preshared_key }}</code></div>
        </div>
        <p x-show="!showKeys" class="text-xs text-gray-500 dark:text-gray-400">Keys disembunyikan untuk keamanan. Klik "Tampilkan" untuk melihat.</p>
    </div>
</div>
@endsection
