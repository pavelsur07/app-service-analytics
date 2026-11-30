<?php

declare(strict_types=1);

namespace App\Ingestion\Ui\Response\Dashboard;

use App\Ingestion\Application\Dashboard\DashboardMetrics;

/**
 * Показатели одного периода. Суммы — минорные единицы валюты сводки.
 * Возвраты положительны; реклама и логистика имеют знак, обратный сумме
 * начислений. ДРР, выкуп и доли от выручки — базисные пункты (1250 = 12,5 %).
 * NULL — нет знаменателя или исходный показатель недоступен.
 */
final readonly class DashboardMetricsResponse
{
    public function __construct(
        public int $ordersAmountMinor,
        public int $ordersQuantity,
        public int $salesAmountMinor,
        public int $salesQuantity,
        /** Сумма продаж / календарные дни периода, копейки; ADR-051. */
        public int $salesPerDayMinor,
        /** Сумма продаж / проданные единицы; null при нулевом количестве. */
        public ?int $averageSalePriceMinor,
        public int $returnsAmountMinor,
        public int $returnsQuantity,
        public int $advertisingMinor,
        public ?int $costPerOrderMinor,
        public ?int $drrOrdersBps,
        public ?int $costPerSaleMinor,
        public ?int $drrSalesBps,
        public int $deliveryLogisticsMinor,
        public int $deliveryCount,
        public int $returnLogisticsMinor,
        public int $returnLogisticsCount,
        public ?int $buyoutRateBps,
        public ?int $buyoutQuantity,
        public int $buyoutOrderedQuantity,
        public ?int $buyoutResolutionRateBps,
        /** Прибыль по начислениям; null при неполной загрузке или неизвестной цене. */
        public ?int $profitMinor,
        public ?int $returnsRevenueShareBps,
        public ?int $deliveryLogisticsRevenueShareBps,
        public ?int $returnLogisticsRevenueShareBps,
        public ?int $profitRevenueShareBps,
    ) {
    }

    public static function from(DashboardMetrics $metrics): self
    {
        return new self(
            $metrics->ordersAmountMinor,
            $metrics->ordersQuantity,
            $metrics->salesAmountMinor,
            $metrics->salesQuantity,
            $metrics->salesPerDayMinor,
            $metrics->averageSalePriceMinor,
            $metrics->returnsAmountMinor,
            $metrics->returnsQuantity,
            $metrics->advertisingMinor,
            $metrics->costPerOrderMinor,
            $metrics->drrOrdersBps,
            $metrics->costPerSaleMinor,
            $metrics->drrSalesBps,
            $metrics->deliveryLogisticsMinor,
            $metrics->deliveryCount,
            $metrics->returnLogisticsMinor,
            $metrics->returnLogisticsCount,
            $metrics->buyoutRateBps,
            $metrics->buyoutQuantity,
            $metrics->buyoutOrderedQuantity,
            $metrics->buyoutResolutionRateBps,
            $metrics->profitMinor,
            $metrics->returnsRevenueShareBps,
            $metrics->deliveryLogisticsRevenueShareBps,
            $metrics->returnLogisticsRevenueShareBps,
            $metrics->profitRevenueShareBps,
        );
    }
}
