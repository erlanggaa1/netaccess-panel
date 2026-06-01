<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\VpnUser;

class WireGuardService
{
    public function generateKeys(): array
    {
        if ($this->isWireGuardAvailable()) {
            $privateKey = trim(shell_exec('wg genkey 2>/dev/null') ?? '');
            $publicKey = trim(shell_exec("echo '{$privateKey}' | wg pubkey 2>/dev/null") ?? '');
            $presharedKey = trim(shell_exec('wg genpsk 2>/dev/null') ?? '');
        } else {
            $privateKey = base64_encode(random_bytes(32));
            $publicKey = base64_encode(random_bytes(32));
            $presharedKey = base64_encode(random_bytes(32));
        }

        return [
            'private_key' => $privateKey,
            'public_key' => $publicKey,
            'preshared_key' => $presharedKey,
        ];
    }

    public function getNextAvailableIp(): string
    {
        $network = Setting::get('wireguard_network', '10.10.10.0/24');
        $parts = explode('/', $network);
        $baseIp = $parts[0];
        $octets = explode('.', $baseIp);

        $lastUser = VpnUser::orderByRaw("CAST(REPLACE(REPLACE(assigned_ip, '/', '32'), '" . $octets[0] . '.' . $octets[1] . '.' . $octets[2] . ".', '') AS UNSIGNED) DESC")
            ->first();

        if ($lastUser && $lastUser->assigned_ip) {
            $lastIpParts = explode('/', $lastUser->assigned_ip);
            $lastOctets = explode('.', $lastIpParts[0]);
            $nextHost = ((int) $lastOctets[3]) + 1;
        } else {
            $nextHost = 2; // .1 is server, start clients at .2
        }

        return $octets[0] . '.' . $octets[1] . '.' . $octets[2] . '.' . $nextHost . '/32';
    }

    public function generateUsername(string $customerName): string
    {
        $base = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $customerName));
        $base = substr($base, 0, 15);
        $username = $base . '_vpn_' . rand(100, 999);

        while (VpnUser::where('username', $username)->exists()) {
            $username = $base . '_vpn_' . rand(100, 999);
        }

        return $username;
    }

    public function createClientConfig(VpnUser $vpnUser): string
    {
        $serverPublicKey = Setting::get('wireguard_server_public_key', 'SERVER_PUBLIC_KEY_HERE');
        $endpoint = Setting::get('wireguard_endpoint', '0.0.0.0');
        $port = Setting::get('wireguard_port', '51820');

        return "[Interface]\n" .
            "PrivateKey = {$vpnUser->private_key}\n" .
            "Address = {$vpnUser->assigned_ip}\n" .
            "DNS = {$vpnUser->dns}\n\n" .
            "[Peer]\n" .
            "PublicKey = {$serverPublicKey}\n" .
            "PresharedKey = {$vpnUser->preshared_key}\n" .
            "Endpoint = {$endpoint}:{$port}\n" .
            "AllowedIPs = {$vpnUser->allowed_ips}\n" .
            "PersistentKeepalive = 25\n";
    }

    public function addPeer(VpnUser $vpnUser): bool
    {
        if (!$this->isWireGuardAvailable()) {
            \Log::info("WireGuard not available. Placeholder: would add peer {$vpnUser->public_key}");
            return true;
        }

        $allowedIps = $vpnUser->assigned_ip;
        $cmd = sprintf(
            'sudo wg set wg0 peer %s preshared-key /dev/stdin allowed-ips %s 2>&1',
            escapeshellarg($vpnUser->public_key),
            escapeshellarg($allowedIps)
        );

        $output = shell_exec("echo " . escapeshellarg($vpnUser->preshared_key) . " | {$cmd}");
        \Log::info("WireGuard addPeer: {$output}");

        return true;
    }

    public function removePeer(VpnUser $vpnUser): bool
    {
        if (!$this->isWireGuardAvailable()) {
            \Log::info("WireGuard not available. Placeholder: would remove peer {$vpnUser->public_key}");
            return true;
        }

        $cmd = sprintf('sudo wg set wg0 peer %s remove 2>&1', escapeshellarg($vpnUser->public_key));
        $output = shell_exec($cmd);
        \Log::info("WireGuard removePeer: {$output}");

        return true;
    }

    public function suspendPeer(VpnUser $vpnUser): bool
    {
        return $this->removePeer($vpnUser);
    }

    public function unsuspendPeer(VpnUser $vpnUser): bool
    {
        return $this->addPeer($vpnUser);
    }

    public function syncConfig(): bool
    {
        if (!$this->isWireGuardAvailable()) {
            \Log::info("WireGuard not available. Placeholder: would sync config.");
            return true;
        }

        shell_exec('sudo wg-quick save wg0 2>&1');
        return true;
    }

    public function restartWireGuard(): bool
    {
        if (!$this->isWireGuardAvailable()) {
            \Log::info("WireGuard not available. Placeholder: would restart WireGuard.");
            return true;
        }

        shell_exec('sudo systemctl restart wg-quick@wg0 2>&1');
        return true;
    }

    protected function isWireGuardAvailable(): bool
    {
        $result = shell_exec('which wg 2>/dev/null');
        return !empty(trim($result ?? ''));
    }
}
