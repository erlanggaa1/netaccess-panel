<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\VpnUser;
use App\Services\WireGuardService;
use Illuminate\Console\Command;

class CheckExpiredVpn extends Command
{
    protected $signature = 'vpn:check-expired';
    protected $description = 'Check and suspend expired VPN users';

    public function handle(WireGuardService $wgService): int
    {
        $expiredUsers = VpnUser::where('status', 'active')
            ->where('expired_at', '<', now())
            ->get();

        $count = 0;
        foreach ($expiredUsers as $vpnUser) {
            $vpnUser->update(['status' => 'expired']);
            $wgService->suspendPeer($vpnUser);

            // Update customer status if all VPN users are expired
            $customer = $vpnUser->customer;
            if ($customer->vpnUsers()->where('status', 'active')->count() === 0) {
                $customer->update(['status' => 'expired']);
            }

            ActivityLog::create([
                'user_id' => null,
                'action' => 'auto_expire_vpn',
                'description' => "Auto expired VPN user: {$vpnUser->username}",
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Scheduler',
            ]);

            $count++;
        }

        $this->info("Processed {$count} expired VPN users.");
        return self::SUCCESS;
    }
}
