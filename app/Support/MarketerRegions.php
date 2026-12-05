<?php
namespace App\Support;
use App\Models\RegionalTour;
class MarketerRegions
{
    public static function options(): array { return RegionalTour::GHANA_REGIONS; }
    public static function normalize(?string $value): string
    {
        $bare = preg_replace('/\s+Region$/i', '', preg_replace('/\s+/', ' ', trim((string)$value)));
        foreach (self::options() as $region) if (strcasecmp($region, $bare) === 0) return $region;
        return $bare;
    }
    public static function variants(string $value): array
    {
        $region=self::normalize($value);
        return $region==='' ? [] : [$region, $region.' Region'];
    }
}
