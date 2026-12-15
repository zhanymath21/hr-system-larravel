<?php

namespace App\Enums;

enum CandidateStatus: string
{
    case NEW                = 'new';
    case CV_SCREENING       = 'cv_screening';
    case SHORTLISTED        = 'shortlisted';
    case INTERVIEW_SCHEDULED = 'interview_scheduled';
    case INTERVIEWED        = 'interviewed';
    case PASSED             = 'passed';
    case FAILED             = 'failed';
    case OFFERED            = 'offered';
    case HIRED              = 'hired';
    case REJECTED           = 'rejected';
    case ON_HOLD            = 'on_hold';

    public function label(): string
    {
        return str($this->value)->replace('_', ' ')->title();
    }

    public function badge(): string
    {
        return match ($this) {
            self::NEW               => 'secondary',
            self::CV_SCREENING      => 'info',
            self::SHORTLISTED       => 'primary',
            self::INTERVIEW_SCHEDULED, self::INTERVIEWED => 'warning',
            self::PASSED, self::OFFERED, self::HIRED => 'success',
            self::FAILED, self::REJECTED => 'danger',
            self::ON_HOLD           => 'dark',
        };
    }
}
