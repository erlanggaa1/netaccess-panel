<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = Package::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('service_type')) {
            $query->where('service_type', $request->service_type);
        }

        $packages = $query->withCount('vpnUsers')
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('packages.index', compact('packages'));
    }

    public function create()
    {
        return view('packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'service_type' => 'required|in:vpn,monitoring,hosting,backup,vps',
            'price' => 'required|numeric|min:0',
            'setup_fee' => 'nullable|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'max_users' => 'required|integer|min:1',
            'bandwidth_limit' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:2000',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['setup_fee'] = $validated['setup_fee'] ?? 0;

        $package = Package::create($validated);
        ActivityLog::log('create_package', "Created package: {$package->name}");

        return redirect()->route('packages.index')
            ->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Package $package)
    {
        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'service_type' => 'required|in:vpn,monitoring,hosting,backup,vps',
            'price' => 'required|numeric|min:0',
            'setup_fee' => 'nullable|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'max_users' => 'required|integer|min:1',
            'bandwidth_limit' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:2000',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['setup_fee'] = $validated['setup_fee'] ?? 0;

        $package->update($validated);
        ActivityLog::log('update_package', "Updated package: {$package->name}");

        return redirect()->route('packages.index')
            ->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(Package $package)
    {
        if ($package->vpnUsers()->count() > 0) {
            return back()->with('error', 'Paket tidak bisa dihapus karena masih digunakan.');
        }

        $name = $package->name;
        $package->delete();
        ActivityLog::log('delete_package', "Deleted package: {$name}");

        return redirect()->route('packages.index')
            ->with('success', 'Paket berhasil dihapus.');
    }
}
