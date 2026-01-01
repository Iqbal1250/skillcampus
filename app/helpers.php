<?php

if (! function_exists('formatDuration')) {
    function formatDuration(int $seconds): string
    {
        $minutes = intdiv($seconds, 60);
        $remainingSeconds = $seconds % 60;

        if ($minutes > 0 && $remainingSeconds > 0) {
            return "{$minutes} menit {$remainingSeconds} detik";
        }

        if ($minutes > 0) {
            return "{$minutes} menit";
        }

        return "{$remainingSeconds} detik";
    }
}

if (! function_exists('formatDateIndo')) {
    function formatDateIndo($date): string
    {
        $months = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        $day = date('d', strtotime($date));
        $month = $months[(int)date('m', strtotime($date))];
        $year = date('Y', strtotime($date));

        return "{$day} {$month} {$year}";
    }
}

if (! function_exists('formatCurrency')) {
    function formatCurrency($amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (! function_exists('calculatePercentage')) {
    function calculatePercentage($part, $total): float
    {
        if ($total == 0) {
            return 0;
        }
        return ($part / $total) * 100;
    }
}
