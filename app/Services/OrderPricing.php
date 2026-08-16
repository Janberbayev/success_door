<?php

namespace App\Services;

class OrderPricing
{
    public const SIZE_PRICES = [
        '1-комнатная квартира' => 180000,
        '2-комнатная квартира' => 240000,
        '3-комнатная квартира' => 320000,
        'Частный дом' => 420000,
        'Офис' => 450000,
        'Отдельный груз' => 90000,
    ];

    public const EXTRA_PRICES = [
        'Упаковка вещей' => 25000,
        'Коробки' => 8000,
        'Стретч-плёнка' => 5000,
        'Пузырчатая плёнка' => 7000,
        'Разборка мебели' => 15000,
        'Сборка мебели' => 15000,
    ];

    public const TYPE_SIZES = [
        'Квартирный переезд' => [
            '1-комнатная квартира',
            '2-комнатная квартира',
            '3-комнатная квартира',
            'Частный дом',
        ],
        'Офисный переезд' => [
            'Офис',
        ],
        'Грузоперевозки' => [
            'Отдельный груз',
            'Частный дом',
            'Офис',
        ],
        'На дачу / в пригород' => [
            '1-комнатная квартира',
            '2-комнатная квартира',
            '3-комнатная квартира',
            'Частный дом',
            'Отдельный груз',
        ],
        'Межгород' => [
            '1-комнатная квартира',
            '2-комнатная квартира',
            '3-комнатная квартира',
            'Частный дом',
            'Офис',
            'Отдельный груз',
        ],
        'Только грузчики' => [
            '1-комнатная квартира',
            '2-комнатная квартира',
            '3-комнатная квартира',
            'Частный дом',
            'Офис',
            'Отдельный груз',
        ],
    ];

    public const ALLOWED_SIZES = [
        '1-комнатная квартира',
        '2-комнатная квартира',
        '3-комнатная квартира',
        'Частный дом',
        'Офис',
        'Отдельный груз',
    ];

    public const ALLOWED_TYPES = [
        'Квартирный переезд',
        'Офисный переезд',
        'Грузоперевозки',
        'На дачу / в пригород',
        'Межгород',
        'Только грузчики',
    ];

    /**
     * @param  array{move_type?:string,move_size:string,from_floor?:int|null,from_elevator?:string|null,to_floor?:int|null,to_elevator?:string|null,extra_services?:array<int,string>|null}  $data
     */
    public function calculate(array $data): int
    {
        $size = $data['move_size'] ?? '';
        $type = $data['move_type'] ?? '';
        $base = self::SIZE_PRICES[$size] ?? 0;

        if ($type === 'Только грузчики') {
            $base = (int) round($base * 0.55);
        }

        $total = $base;
        $total += $this->floorSurcharge($data['from_floor'] ?? null, $data['from_elevator'] ?? 'Да');
        $total += $this->floorSurcharge($data['to_floor'] ?? null, $data['to_elevator'] ?? 'Да');

        foreach ($data['extra_services'] ?? [] as $service) {
            $total += self::EXTRA_PRICES[$service] ?? 0;
        }

        return max(0, $total);
    }

    private function floorSurcharge(mixed $floor, ?string $elevator): int
    {
        $floor = (int) ($floor ?? 0);
        if ($floor <= 1) {
            return 0;
        }

        $elevator = $elevator ?: 'Да';

        return match ($elevator) {
            'Нет' => ($floor - 1) * 5000,
            'Грузовой' => ($floor - 1) * 2000,
            default => 0,
        };
    }

    public static function sizeAllowedForType(string $type, string $size): bool
    {
        $allowed = self::TYPE_SIZES[$type] ?? [];

        return in_array($size, $allowed, true);
    }
}
