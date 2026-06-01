<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    protected array $settingKeys = [
        'business_name', 'business_logo', 'whatsapp_number',
        'payment_bank_name', 'payment_account_number', 'payment_account_name',
        'qris_image', 'invoice_footer',
        'whatsapp_template_h7', 'whatsapp_template_h3',
        'whatsapp_template_h1', 'whatsapp_template_expired',
        'wireguard_server_public_key', 'wireguard_server_private_key',
        'wireguard_endpoint', 'wireguard_port', 'wireguard_network', 'wireguard_dns',
    ];

    public function index()
    {
        $settings = [];
        foreach ($this->settingKeys as $key) {
            $settings[$key] = Setting::get($key, '');
        }
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'business_name' => 'nullable|string|max:255',
            'whatsapp_number' => 'nullable|string|max:20',
            'payment_bank_name' => 'nullable|string|max:255',
            'payment_account_number' => 'nullable|string|max:50',
            'payment_account_name' => 'nullable|string|max:255',
            'invoice_footer' => 'nullable|string|max:2000',
            'whatsapp_template_h7' => 'nullable|string|max:2000',
            'whatsapp_template_h3' => 'nullable|string|max:2000',
            'whatsapp_template_h1' => 'nullable|string|max:2000',
            'whatsapp_template_expired' => 'nullable|string|max:2000',
            'wireguard_server_public_key' => 'nullable|string|max:255',
            'wireguard_server_private_key' => 'nullable|string|max:255',
            'wireguard_endpoint' => 'nullable|string|max:255',
            'wireguard_port' => 'nullable|string|max:10',
            'wireguard_network' => 'nullable|string|max:50',
            'wireguard_dns' => 'nullable|string|max:255',
            'business_logo' => 'nullable|file|mimes:jpg,jpeg,png,svg|max:2048',
            'qris_image' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        foreach ($this->settingKeys as $key) {
            if ($key === 'business_logo' && $request->hasFile('business_logo')) {
                $path = $request->file('business_logo')->store('settings', 'public');
                Setting::set($key, $path);
            } elseif ($key === 'qris_image' && $request->hasFile('qris_image')) {
                $path = $request->file('qris_image')->store('settings', 'public');
                Setting::set($key, $path);
            } elseif ($request->has($key) && $key !== 'business_logo' && $key !== 'qris_image') {
                Setting::set($key, $request->input($key, ''));
            }
        }

        ActivityLog::log('update_settings', 'Settings updated');

        return back()->with('success', 'Settings berhasil disimpan.');
    }
}
