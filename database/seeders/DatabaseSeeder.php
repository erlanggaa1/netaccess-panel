<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default Admin Owner
        User::create([
            'name' => 'Admin Owner',
            'email' => 'admin@netaccess.local',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // Default Packages
        $packages = [
            ['name' => 'VPN CCTV Basic', 'service_type' => 'vpn', 'price' => 50000, 'setup_fee' => 25000, 'duration_days' => 30, 'max_users' => 1, 'description' => 'Paket VPN dasar untuk remote CCTV, 1 user.'],
            ['name' => 'VPN Personal', 'service_type' => 'vpn', 'price' => 75000, 'setup_fee' => 0, 'duration_days' => 30, 'max_users' => 1, 'description' => 'Paket VPN personal untuk akses remote.'],
            ['name' => 'VPN Kantor', 'service_type' => 'vpn', 'price' => 150000, 'setup_fee' => 50000, 'duration_days' => 30, 'max_users' => 5, 'description' => 'Paket VPN kantor, hingga 5 user.'],
            ['name' => 'Monitoring Basic', 'service_type' => 'monitoring', 'price' => 100000, 'setup_fee' => 0, 'duration_days' => 30, 'max_users' => 1, 'description' => 'Monitoring server basic.'],
            ['name' => 'Hosting Basic', 'service_type' => 'hosting', 'price' => 50000, 'setup_fee' => 0, 'duration_days' => 30, 'max_users' => 1, 'description' => 'Shared hosting basic.'],
        ];

        foreach ($packages as $pkg) {
            Package::create($pkg);
        }

        // Default Settings
        $settings = [
            'business_name' => 'NetAccess',
            'whatsapp_number' => '6281234567890',
            'payment_bank_name' => 'BCA',
            'payment_account_number' => '1234567890',
            'payment_account_name' => 'NetAccess',
            'invoice_footer' => 'Terima kasih atas kepercayaan Anda. Pembayaran dapat dilakukan via transfer bank atau QRIS.',
            'wireguard_server_public_key' => '',
            'wireguard_server_private_key' => '',
            'wireguard_endpoint' => '0.0.0.0',
            'wireguard_port' => '51820',
            'wireguard_network' => '10.10.10.0/24',
            'wireguard_dns' => '1.1.1.1, 8.8.8.8',
            'whatsapp_template_h7' => "Halo {name}, layanan {package_name} Anda akan expired pada {expired_date}.\nTotal tagihan: Rp {total}.\nSilakan lakukan pembayaran agar layanan tetap aktif.\nTerima kasih. - {business_name}",
            'whatsapp_template_h3' => "Halo {name}, layanan {package_name} Anda akan expired 3 hari lagi ({expired_date}).\nTotal tagihan: Rp {total}.\nSegera lakukan pembayaran.\nTerima kasih. - {business_name}",
            'whatsapp_template_h1' => "Halo {name}, layanan {package_name} Anda akan expired BESOK ({expired_date}).\nTotal tagihan: Rp {total}.\nSegera lakukan pembayaran agar layanan tidak terputus.\nTerima kasih. - {business_name}",
            'whatsapp_template_expired' => "Halo {name}, layanan {package_name} Anda sudah EXPIRED pada {expired_date}.\nTotal tagihan: Rp {total}.\nLayanan akan di-suspend jika tidak segera dibayar.\nTerima kasih. - {business_name}",
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
