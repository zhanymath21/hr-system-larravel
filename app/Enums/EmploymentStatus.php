<?php

namespace App\Enums;

enum EmploymentStatus: string
{
    case ACTIVE     = 'active';
    case INACTIVE   = 'inactive';
    case PROBATION  = 'probation';
    case RESIGNED   = 'resigned';
    case TERMINATED = 'terminated';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE     => 'Active',
            self::INACTIVE   => 'Inactive',
            self::PROBATION  => 'Probation',
            self::RESIGNED   => 'Resigned',
            self::TERMINATED => 'Terminated',
        };
    }
}
