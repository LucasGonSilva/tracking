<?php

namespace App\Enums;

enum FreightStatus: string
{
    case IN_TRANSIT = 'Em Trânsito';
    case OUT_FOR_DELIVERY = 'Saiu para entrega';
    case DELIVERED = 'Entregue';

    public function getLabelColor(): string
    {
        return match($this) {
            self::IN_TRANSIT => 'bg-yellow-100 text-yellow-800',
            self::OUT_FOR_DELIVERY => 'bg-blue-100 text-blue-800',
            self::DELIVERED => 'bg-green-100 text-green-800',
        };
    }
}
