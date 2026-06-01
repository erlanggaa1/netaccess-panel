@extends('layouts.app')
@section('title', 'Settings')

@section('content')
<form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf

    {{-- Business --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Business</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Bisnis</label>
                <input type="text" name="business_name" value="{{ $settings['business_name'] }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">WhatsApp Number</label>
                <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Logo Bisnis</label>
                <input type="file" name="business_logo" accept=".jpg,.jpeg,.png,.svg" class="w-full text-sm text-gray-600 dark:text-gray-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700">
                @if($settings['business_logo'])<p class="text-xs text-gray-500 mt-1">Current: {{ $settings['business_logo'] }}</p>@endif
            </div>
        </div>
    </div>

    {{-- Payment --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Payment</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bank</label>
                <input type="text" name="payment_bank_name" value="{{ $settings['payment_bank_name'] }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No Rekening</label>
                <input type="text" name="payment_account_number" value="{{ $settings['payment_account_number'] }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Atas Nama</label>
                <input type="text" name="payment_account_name" value="{{ $settings['payment_account_name'] }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">QRIS Image</label>
                <input type="file" name="qris_image" accept=".jpg,.jpeg,.png" class="w-full text-sm text-gray-600 dark:text-gray-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Invoice Footer</label>
                <textarea name="invoice_footer" rows="2" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">{{ $settings['invoice_footer'] }}</textarea>
            </div>
        </div>
    </div>

    {{-- WireGuard --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">WireGuard Server</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Server Public Key</label>
                <input type="text" name="wireguard_server_public_key" value="{{ $settings['wireguard_server_public_key'] }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-mono"></div>
            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Server Private Key</label>
                <input type="password" name="wireguard_server_private_key" value="{{ $settings['wireguard_server_private_key'] }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-mono"></div>
            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Endpoint</label>
                <input type="text" name="wireguard_endpoint" value="{{ $settings['wireguard_endpoint'] }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none"></div>
            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Port</label>
                <input type="text" name="wireguard_port" value="{{ $settings['wireguard_port'] }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none"></div>
            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">VPN Network</label>
                <input type="text" name="wireguard_network" value="{{ $settings['wireguard_network'] }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none"></div>
            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">DNS</label>
                <input type="text" name="wireguard_dns" value="{{ $settings['wireguard_dns'] }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none"></div>
        </div>
    </div>

    {{-- WhatsApp Templates --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">WhatsApp Templates</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Variabel: {name}, {package_name}, {expired_date}, {total}, {invoice_number}, {due_date}, {business_name}</p>
        <div class="space-y-4">
            @foreach(['h7' => 'Template H-7', 'h3' => 'Template H-3', 'h1' => 'Template H-1', 'expired' => 'Template Expired'] as $key => $label)
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $label }}</label>
                <textarea name="whatsapp_template_{{ $key }}" rows="3" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">{{ $settings['whatsapp_template_' . $key] }}</textarea>
            </div>
            @endforeach
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-2.5 rounded-lg text-sm transition-colors">Simpan Settings</button>
    </div>
</form>
@endsection
