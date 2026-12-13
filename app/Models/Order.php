<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'from_address',
        'from_floor',
        'from_elevator',
        'to_address',
        'to_floor',
        'to_elevator',
        'move_type',
        'move_size',
        'vehicle_type',
        'movers_count',
        'estimated_price',
        'move_date',
        'move_time',
        'client_name',
        'client_phone',
        'comment',
        'extra_services',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'move_date' => 'date',
            'estimated_price' => 'integer',
            'movers_count' => 'integer',
            'extra_services' => 'array',
        ];
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'new' => 'Новая',
            'in_progress' => 'В работе',
            'done' => 'Завершена',
            'cancelled' => 'Отменена',
            default => $this->status,
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'new' => 'badge-new',
            'in_progress' => 'badge-progress',
            'done' => 'badge-done',
            'cancelled' => 'badge-cancel',
            default => 'badge-new',
        };
    }
}
