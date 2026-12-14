<?php

namespace App\Support;

enum AdvanceStatus: string
{
    case InProgress = 'En ejecución';
    case Finalized = 'Finalizada';
    case Continuous = 'Continua';
    case NotPerformed = 'No realizada';

    public static function values(): array
    {
        return array_map(
            static fn (self $status): string => $status->value,
            self::cases(),
        );
    }
}
