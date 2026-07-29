<?php

namespace App\Console\Commands;

use App\Models\LoyaltyPoint;
use Illuminate\Console\Command;

class DecayTiers extends Command
{
    protected $signature = 'loyalty:decay-tiers';

    protected $description = 'Reduce el tier de usuarios inactivos (>12 meses sin actividad)';

    public function handle()
    {
        $cutoff = now()->subYear();
        $affected = 0;

        LoyaltyPoint::where(function ($q) use ($cutoff) {
            $q->whereNull('last_activity_at')
              ->orWhere('last_activity_at', '<', $cutoff);
        })->whereIn('tier', [LoyaltyPoint::TIER_GOLD, LoyaltyPoint::TIER_SILVER])
          ->chunk(100, function ($records) use (&$affected) {
              foreach ($records as $lp) {
                  $newTier = match ($lp->tier) {
                      LoyaltyPoint::TIER_GOLD => LoyaltyPoint::TIER_SILVER,
                      LoyaltyPoint::TIER_SILVER => LoyaltyPoint::TIER_BRONZE,
                      default => $lp->tier,
                  };
                  $lp->update(['tier' => $newTier]);
                  $affected++;
              }
          });

        $this->info("Tiers degradados: {$affected}");
    }
}
