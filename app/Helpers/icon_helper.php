<?php

use App\Constants\Icons;

if (!defined('ORION_ADMIN_FEE')) {
    define('ORION_ADMIN_FEE', 2500);
}

if (!defined('ORION_MEDICINE_UNIT_PRICE')) {
    define('ORION_MEDICINE_UNIT_PRICE', 15000);
}

if (!function_exists('calculate_prescription_cost')) {
    function calculate_prescription_cost(array $items): float
    {
        $total = 0.0;
        foreach ($items as $item) {
            $qty = max(0, (int) ($item['quantity'] ?? 0));
            $unitPrice = isset($item['unit_price']) && is_numeric($item['unit_price'])
                ? (float) $item['unit_price']
                : (float) ORION_MEDICINE_UNIT_PRICE;
            $total += ($qty * $unitPrice);
        }
        return $total;
    }
}

if (!function_exists('icon')) {
    function icon(string $name, int $size = 24, string $additionalClasses = ''): string
    {
        $svgData = Icons::getSvgData($name);
        if (!$svgData) {
            return '';
        }

        return sprintf(
            '<svg class="%s" width="%d" height="%d" viewBox="0 0 64 64" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">%s</svg>',
            esc($additionalClasses),
            $size,
            $size,
            $svgData
        );
    }
}

if (!function_exists('iconButton')) {
    function iconButton(string $name, string $ariaLabel, string $additionalClasses = '', int $size = 24): string
    {
        $iconHtml = icon($name, $size);
        return sprintf(
            '<button type="button" aria-label="%s" class="%s hover:opacity-80 transition-opacity focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#003E7E] rounded-full">%s</button>',
            esc($ariaLabel),
            esc($additionalClasses),
            $iconHtml
        );
    }
}

if (!function_exists('format_rupiah')) {
    function format_rupiah(float|int|string|null $amount): string
    {
        return 'Rp' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}

if (!function_exists('format_tanggal_id')) {
    function format_tanggal_id(?string $dateStr, bool $fullMonth = false): string
    {
        if (empty($dateStr)) {
            return '-';
        }
        $ts = strtotime($dateStr);
        if ($ts === false) {
            return esc($dateStr);
        }
        $shortMonths = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $longMonths  = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $monthNum = (int) date('n', $ts);
        $month = $fullMonth ? ($longMonths[$monthNum] ?? '') : ($shortMonths[$monthNum] ?? '');
        return date('d', $ts) . ' ' . $month . ' ' . date('Y', $ts);
    }
}

if (!function_exists('format_bulan_tahun_id')) {
    function format_bulan_tahun_id(?string $dateStr): string
    {
        if (empty($dateStr)) {
            return '-';
        }
        $ts = strtotime($dateStr);
        if ($ts === false) {
            return esc($dateStr);
        }
        $shortMonths = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthNum = (int) date('n', $ts);
        return ($shortMonths[$monthNum] ?? '') . ' ' . date('Y', $ts);
    }
}

if (!function_exists('format_waktu_wib')) {
    function format_waktu_wib(?string $timeStr): string
    {
        if (empty($timeStr)) {
            return '-';
        }
        $ts = strtotime($timeStr);
        if ($ts === false) {
            return esc($timeStr);
        }
        return date('H:i', $ts) . ' WIB';
    }
}

if (!function_exists('format_datetime_wib')) {
    function format_datetime_wib(?string $dateTimeStr): string
    {
        if (empty($dateTimeStr)) {
            return '-';
        }
        $ts = strtotime($dateTimeStr);
        if ($ts === false) {
            return esc($dateTimeStr);
        }
        return format_tanggal_id($dateTimeStr, false) . ', ' . date('H:i', $ts) . ' WIB';
    }
}

if (!function_exists('role_label')) {
    function role_label(?string $role): string
    {
        return match (strtolower((string) $role)) {
            'admin'   => 'Admin',
            'doctor'  => 'Dokter',
            'farmasi' => 'Apoteker',
            'patient' => 'Pasien',
            default   => 'Pengguna',
        };
    }
}

if (!function_exists('gender_label')) {
    function gender_label(?string $gender): string
    {
        return match (strtolower((string) $gender)) {
            'male'   => 'Laki-laki',
            'female' => 'Perempuan',
            default  => '-',
        };
    }
}

if (!function_exists('tx_type_label')) {
    function tx_type_label(?string $type): string
    {
        return match (strtolower((string) $type)) {
            'prescription' => 'Tebus Obat',
            'consultation' => 'Konsultasi',
            default        => 'Lainnya',
        };
    }
}

if (!function_exists('payment_status_meta')) {
    function payment_status_meta(?string $status): array
    {
        return match (strtolower((string) $status)) {
            'paid' => [
                'label' => 'Lunas',
                'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'dot'   => 'bg-emerald-600',
            ],
            'waiting_verification' => [
                'label' => 'Menunggu Verifikasi',
                'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]',
                'dot'   => 'bg-[#003E7E]',
            ],
            'failed' => [
                'label' => 'Gagal',
                'class' => 'bg-red-50 text-[#B91C1C] border border-red-200',
                'dot'   => 'bg-[#DC2626]',
            ],
            default => [
                'label' => 'Menunggu',
                'class' => 'bg-amber-50 text-amber-800 border border-amber-200',
                'dot'   => 'bg-amber-600',
            ],
        };
    }
}

if (!function_exists('appointment_status_meta')) {
    function appointment_status_meta(?string $status): array
    {
        return match (strtolower((string) $status)) {
            'unpaid' => [
                'label' => 'Belum Dibayar',
                'class' => 'bg-amber-50 text-amber-800 border border-amber-200',
                'dot'   => 'bg-amber-600',
            ],
            'pending' => [
                'label' => 'Menunggu Konfirmasi',
                'class' => 'bg-amber-50 text-amber-800 border border-amber-200',
                'dot'   => 'bg-amber-600',
            ],
            'confirmed' => [
                'label' => 'Dikonfirmasi',
                'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]',
                'dot'   => 'bg-[#003E7E]',
            ],
            'completed' => [
                'label' => 'Selesai',
                'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'dot'   => 'bg-emerald-600',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'class' => 'bg-red-50 text-[#B91C1C] border border-red-200',
                'dot'   => 'bg-[#DC2626]',
            ],
            default => [
                'label' => ucfirst((string) $status),
                'class' => 'bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6]',
                'dot'   => 'bg-[#8C8A84]',
            ],
        };
    }
}

if (!function_exists('prescription_status_meta')) {
    function prescription_status_meta(?string $status, bool $isPharmacy = false): array
    {
        return match (strtolower((string) $status)) {
            'issued' => [
                'label' => 'Belum Ditebus',
                'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]',
                'dot'   => 'bg-[#003E7E]',
            ],
            'redeemed' => [
                'label' => $isPharmacy ? 'Perlu Disiapkan' : 'Menunggu Apotek',
                'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]',
                'dot'   => 'bg-[#003E7E]',
            ],
            'preparing' => [
                'label' => 'Sedang Disiapkan',
                'class' => 'bg-amber-50 text-amber-800 border border-amber-200',
                'dot'   => 'bg-amber-600',
            ],
            'ready' => [
                'label' => 'Siap Diambil',
                'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'dot'   => 'bg-emerald-600',
            ],
            'completed' => [
                'label' => 'Selesai',
                'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'dot'   => 'bg-emerald-600',
            ],
            default => [
                'label' => ucfirst((string) $status),
                'class' => 'bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6]',
                'dot'   => 'bg-[#8C8A84]',
            ],
        };
    }
}

if (!function_exists('payment_method_label')) {
    function payment_method_label(?string $method): string
    {
        if (empty($method)) {
            return '-';
        }
        return match (strtolower(trim($method))) {
            'bca_va'          => 'BCA Virtual Account',
            'gopay'           => 'GoPay',
            'manual_transfer' => 'Transfer Manual',
            default           => esc($method),
        };
    }
}

if (!function_exists('statusBadge')) {
    function statusBadge(string $status): string
    {
        $meta = appointment_status_meta($status);
        return sprintf(
            '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold %s"><span class="w-1.5 h-1.5 rounded-full %s" aria-hidden="true"></span>%s</span>',
            $meta['class'],
            $meta['dot'],
            esc($meta['label'])
        );
    }
}
