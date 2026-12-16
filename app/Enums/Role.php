<?php

namespace App\Enums;

enum Role: string
{
    case Requester = 'requester';
    case Validator = 'validator';
    case Buyer = 'buyer';
    case Administrator = 'administrator';

    public function label(): string
    {
        return match ($this) {
            self::Requester => 'Demandeur',
            self::Validator => 'Valideur',
            self::Buyer => 'Acheteur',
            self::Administrator => 'Administrateur',
        };
    }
}
