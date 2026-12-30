<?php
declare(strict_types=1);
namespace Bruxlings\SmallPetCageWelfare;
final class Evaluator {
    public static function checkRatCage(int $wCm, int $dCm, int $hCm, int $barMm): bool {
        return ($wCm * $dCm) >= 4000 && ($wCm * $dCm * $hCm) >= 200000 && $barMm <= 13;
    }
}
