<?php
// config.php — single source of truth for booking rules

/* =========================
   Core settings
   ========================= */
const APP_TZ            = 'Asia/Manila'; // Always use PH time
date_default_timezone_set(APP_TZ);

const CAP_PER_SLOT      = 3;   // per-attorney capacity per slot (AM or PM)

const CUT_AM_END_HOUR   = 10;  // after 10:00 today, AM is no longer bookable
const CUT_PM_END_HOUR   = 17;  // after 17:00 today, PM is no longer bookable

// OPEN days of week (ISO 8601: 1=Mon ... 7=Sun).  Mon–Fri OPEN; Sat/Sun CLOSED.
const OPEN_DOW          = [1,2,3,4,5];

// Email token validity (minutes)
const TOKEN_TTL_MINUTES = 120;

/* =========================
   Holiday calendar (PH + Makati)
   =========================
   We build a single HOLIDAYS[] = ['YYYY-MM-DD', ...] for the current and next year.
   - Fixed-date PH holidays are generated.
   - Holy Week (Maundy Thu, Good Fri) is computed.
   - You can fill MOVABLE_PH_HOLIDAYS (CNY, Eid, etc) per year.
   - Add Makati LGU holidays per year in LGU_HOLIDAYS_MAKATI.
*/

// --------------- helpers ---------------
/** Return YYYY-MM-DD */
function ymd(int $y, int $m, int $d): string {
    return sprintf('%04d-%02d-%02d', $y, $m, $d);
}

/** Nth weekday of a month (weekday: 1=Mon..7=Sun), returns YYYY-MM-DD */
function nth_weekday_of_month(int $year, int $month, int $weekdayISO, int $n): string {
    $dt = new DateTime("$year-$month-01", new DateTimeZone(APP_TZ));
    $firstIso = (int)$dt->format('N'); // 1..7
    $offset = ($weekdayISO - $firstIso + 7) % 7;
    $day = 1 + $offset + 7 * ($n - 1);
    $daysInMonth = (int)$dt->format('t');
    if ($day > $daysInMonth) $day = $daysInMonth; // clamp
    return ymd($year, $month, $day);
}

/** Last weekday of a month (weekdayISO: 1..7), returns YYYY-MM-DD */
function last_weekday_of_month(int $year, int $month, int $weekdayISO): string {
    $dt = new DateTime("last day of $year-$month", new DateTimeZone(APP_TZ));
    $lastIso = (int)$dt->format('N'); // 1..7
    $delta = ($lastIso - $weekdayISO + 7) % 7;
    $dt->modify("-$delta day");
    return $dt->format('Y-m-d');
}

/** Anonymous Gregorian computus -> Easter Sunday (YYYY-MM-DD) */
function easter_sunday(int $year): string {
    $a = $year % 19;
    $b = intdiv($year, 100);
    $c = $year % 100;
    $d = intdiv($b, 4);
    $e = $b % 4;
    $f = intdiv($b + 8, 25);
    $g = intdiv($b - $f + 1, 3);
    $h = (19*$a + $b - $d - $g + 15) % 30;
    $i = intdiv($c, 4);
    $k = $c % 4;
    $l = (32 + 2*$e + 2*$i - $h - $k) % 7;
    $m = intdiv($a + 11*$h + 22*$l, 451);
    $month = intdiv($h + $l - 7*$m + 114, 31);
    $day   = (($h + $l - 7*$m + 114) % 31) + 1;
    return ymd($year, $month, $day); // Easter Sunday
}

/** Holy week: returns [maundyThu, goodFri] */
function holy_week(int $year): array {
    $easter = new DateTime(easter_sunday($year), new DateTimeZone(APP_TZ));
    $maundy = (clone $easter)->modify('-3 day')->format('Y-m-d'); // Thursday
    $good   = (clone $easter)->modify('-2 day')->format('Y-m-d'); // Friday
    return [$maundy, $good];
}

/** PH fixed-date holidays for a given year (national, commonly observed) */
function ph_fixed_holidays(int $year): array {
    $arr = [
        ymd($year, 1, 1),   // New Year's Day
        ymd($year, 4, 9),   // Araw ng Kagitingan
        ymd($year, 5, 1),   // Labor Day
        ymd($year, 6, 12),  // Independence Day
        ymd($year, 8, 21),  // Ninoy Aquino Day (special)
        // National Heroes Day: last Monday of August
        last_weekday_of_month($year, 8, 1), // 1=Mon
        ymd($year, 11, 1),  // All Saints' Day (special)
        ymd($year, 11, 30), // Bonifacio Day
        ymd($year, 12, 8),  // Immaculate Conception (special)
        ymd($year, 12, 24), // Christmas Eve (special)
        ymd($year, 12, 25), // Christmas Day
        ymd($year, 12, 30), // Rizal Day
        ymd($year, 12, 31), // Last Day of the Year (special)
        ymd($year, 2, 25),  // EDSA People Power Revolution (include by default)
        ymd($year, 11, 2),  // All Souls' Day (special)
    ];
    return array_values(array_unique($arr));
}

/**
 * Movable PH holidays per year (fill with official proclamations when available):
 *   Chinese New Year, Eid’l Fitr, Eid’l Adha, added special days
 * Format: 'YYYY' => ['YYYY-MM-DD', ...]
 */
const MOVABLE_PH_HOLIDAYS = [
    // '2025' => ['2025-01-29', '2025-03-31', '2025-06-07'], // EXAMPLES – replace with official
];

/**
 * Makati LGU holidays per year (add official city holidays here)
 * Format: 'YYYY' => ['YYYY-MM-DD', ...]
 */
const LGU_HOLIDAYS_MAKATI = [
    // '2025' => ['2025-06-01'], // Example only – confirm official proclamations
];

/** Build the unified holiday list for [current, next] years */
function build_holidays(): array {
    $years = [ (int)date('Y'), (int)date('Y') + 1 ];

    $all = [];
    foreach ($years as $y) {
        // fixed national
        $all = array_merge($all, ph_fixed_holidays($y));

        // holy week (Maundy Thu, Good Fri)
        [$thu, $fri] = holy_week($y);
        $all[] = $thu;
        $all[] = $fri;

        // movable national (when declared)
        $key = (string)$y;
        if (!empty(MOVABLE_PH_HOLIDAYS[$key])) {
            $all = array_merge($all, MOVABLE_PH_HOLIDAYS[$key]);
        }

        // Makati LGU holidays
        if (!empty(LGU_HOLIDAYS_MAKATI[$key])) {
            $all = array_merge($all, LGU_HOLIDAYS_MAKATI[$key]);
        }
    }

    // normalize + unique + sorted
    $all = array_values(array_unique(array_map('strval', $all)));
    sort($all);
    return $all;
}

// We can’t assign a function result to a const, so we define():
define('HOLIDAYS', build_holidays());

/*
   What the rest of the app consumes:
   - APP_TZ, CAP_PER_SLOT, CUT_AM_END_HOUR, CUT_PM_END_HOUR, OPEN_DOW, TOKEN_TTL_MINUTES
   - HOLIDAYS (array of 'YYYY-MM-DD') — used by UI to grey out dates AND by backend to refuse bookings
*/
