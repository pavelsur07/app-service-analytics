<?php

declare(strict_types=1);

namespace App\Ingestion\Infrastructure\Query\Dashboard;

final class DashboardRevenueShareSql
{
    // Поля долей и изменений передаются на фронтенд как JSON-числа.
    public const int MAX_EXACT_BASIS_POINTS = 9_007_199_254_740_991;

    private function __construct()
    {
    }

    public static function basisPoints(string $amount, string $revenue): string
    {
        // Целое частное в половинах б.п. сохраняет порог округления.
        // DIV усекает к нулю, умножение на 0,5 точно, ROUND округляет половину от нуля.
        $rounded = "ROUND(0.5::numeric * DIV(20000::numeric * ({$amount}), NULLIF({$revenue}, 0)))";

        return 'CASE WHEN ABS('.$rounded.') <= '.self::MAX_EXACT_BASIS_POINTS.' THEN '.$rounded.'::bigint END';
    }
}
