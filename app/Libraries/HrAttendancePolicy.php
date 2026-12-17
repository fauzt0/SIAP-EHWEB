<?php

declare(strict_types=1);

namespace App\Libraries;

/**
 * Modo de asistencia corporativo: manual (reloj) o login automático.
 */
class HrAttendancePolicy
{
    public const MODE_MANUAL = 'manual';
    public const MODE_LOGIN  = 'login';

    public static function mode(): string
    {
        try {
            $row = db_connect()->table('org_company_profile')
                ->select('attendance_mode')
                ->where('deleted_at', null)
                ->get()
                ->getRow();
            $mode = $row->attendance_mode ?? self::MODE_MANUAL;
        } catch (\Throwable) {
            return self::MODE_MANUAL;
        }

        return $mode === self::MODE_LOGIN ? self::MODE_LOGIN : self::MODE_MANUAL;
    }

    public static function isLoginMode(): bool
    {
        return self::mode() === self::MODE_LOGIN;
    }
}
