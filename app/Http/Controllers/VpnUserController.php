<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Package;
use App\Models\VpnUser;
use App\Services\WireGuardService;
use Illuminate\Http\Request;

class VpnUserController extends Controller
{
    protected WireGuardService $wgService;

    public function __construct(WireGuardService $wgService)
    {
        $this->wgService = $wgService;
    }

    public function index(Request $request)
    {
        $query = VpnUser::with('customer', 'package');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('assigned_ip', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $vpnUsers = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('vpn-users.index', compact('vpnUsers'));
    }

    public function create()
    {
        $customers = Customer::where('status', 'active')->orderBy('name')->get();
        $packages = Package::where('is_active', true)->where('service_type', 'vpn')->orderBy('name')->get();
        return view('vpn-users.create', compact('customers', 'packages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'package_id' => 'required|exists:packages,id',
            'dns' => 'nullable|string|max:255',
            'allowed_ips' => 'nullable|string|max:255',
        ]);

        $customer = Customer::findOrFail($validated['customer_id']);
        $package = Package::findOrFail($validated['package_id']);

        $keys = $this->wgService->generateKeys();
        $assignedIp = $this->wgService->getNextAvailableIp();
        $username = $this->wgService->generateUsername($customer->name);

        $vpnUser = VpnUser::create([
            'customer_id' => $customer->id,
            'package_id' => $package->id,
            'username' => $username,
            'public_key' => $keys['public_key'],
            'private_key' => $keys['private_key'],
            'preshared_key' => $keys['preshared_key'],
            'assigned_ip' => $assignedIp,
            'dns' => $validated['dns'] ?? '1.1.1.1, 8.8.8.8',
            'endpoint' => \App\Models\Setting::get('wireguard_endpoint', '0.0.0.0') . ':' . \App\Models\Setting::get('wireguard_port', '51820'),
            'allowed_ips' => $validated['allowed_ips'] ?? '0.0.0.0/0',
            'status' => 'active',
            'started_at' => now(),
            'expired_at' => now()->addDays($package->duration_days),
        ]);

        $this->wgService->addPeer($vpnUser);

        // Auto-generate invoice
        Invoice::create([
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'customer_id' => $customer->id,
            'package_id' => $package->id,
            'vpn_user_id' => $vpnUser->id,
            'subtotal' => $package->price,
            'setup_fee' => $package->setup_fee,
            'discount' => 0,
            'total' => $package->price + $package->setup_fee,
            'status' => 'unpaid',
            'due_date' => now()->addDays(7),
        ]);

        ActivityLog::log('create_vpn_user', "Created VPN user: {$username} for {$customer->name}");

        return redirect()->route('vpn-users.show', $vpnUser)
            ->with('success', 'VPN user berhasil dibuat.');
    }

    public function show(VpnUser $vpnUser)
    {
        $vpnUser->load('customer', 'package', 'invoices');
        $config = $this->wgService->createClientConfig($vpnUser);
        return view('vpn-users.show', compact('vpnUser', 'config'));
    }

    public function downloadConfig(VpnUser $vpnUser)
    {
        $config = $this->wgService->createClientConfig($vpnUser);
        $filename = $vpnUser->username . '.conf';

        return response($config)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    public function suspend(VpnUser $vpnUser)
    {
        $vpnUser->update(['status' => 'suspended']);
        $this->wgService->suspendPeer($vpnUser);
        ActivityLog::log('suspend_vpn_user', "Suspended VPN user: {$vpnUser->username}");

        return back()->with('success', 'VPN user berhasil di-suspend.');
    }

    public function unsuspend(VpnUser $vpnUser)
    {
        $vpnUser->update(['status' => 'active']);
        $this->wgService->unsuspendPeer($vpnUser);
        ActivityLog::log('unsuspend_vpn_user', "Unsuspended VPN user: {$vpnUser->username}");

        return back()->with('success', 'VPN user berhasil di-unsuspend.');
    }

    public function extend(Request $request, VpnUser $vpnUser)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:365',
        ]);

        $currentExpiry = $vpnUser->expired_at ?? now();
        $newExpiry = $currentExpiry->isPast() ? now()->addDays($request->days) : $currentExpiry->addDays($request->days);

        $vpnUser->update([
            'expired_at' => $newExpiry,
            'status' => 'active',
        ]);

        if ($vpnUser->status === 'expired' || $vpnUser->status === 'suspended') {
            $this->wgService->unsuspendPeer($vpnUser);
        }

        ActivityLog::log('extend_vpn_user', "Extended VPN user: {$vpnUser->username} by {$request->days} days");

        return back()->with('success', "Masa aktif VPN user diperpanjang {$request->days} hari.");
    }

    public function destroy(VpnUser $vpnUser)
    {
        $username = $vpnUser->username;
        $this->wgService->removePeer($vpnUser);
        $vpnUser->delete();
        ActivityLog::log('delete_vpn_user', "Deleted VPN user: {$username}");

        return redirect()->route('vpn-users.index')
            ->with('success', 'VPN user berhasil dihapus.');
    }
}
