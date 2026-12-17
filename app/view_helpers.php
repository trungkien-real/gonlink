<?php
declare(strict_types=1);

function icon(string $name, string $class = ''): string
{
    static $p = [
        'link'     => '<path d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.5 1.5"/><path d="M14 11a5 5 0 0 0-7.07 0l-3 3a5 5 0 0 0 7.07 7.07l1.5-1.5"/>',
        'qr'       => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v3M14 20h3M20 20h.01"/>',
        'chart'    => '<path d="M3 3v18h18"/><path d="M7 15l4-5 3 3 5-7"/>',
        'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
        'copy'     => '<rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/>',
        'edit'     => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
        'trash'    => '<path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/>',
        'lock'     => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
        'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'globe'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
        'phone'    => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
        'shield'   => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
        'code'     => '<path d="M8 8l-5 4 5 4M16 8l5 4-5 4M14 5l-4 14"/>',
        'bolt'     => '<path d="M13 2L4 14h7l-1 8 9-12h-7z"/>',
        'check'    => '<path d="M5 12l5 5 9-10"/>',
        'external' => '<path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>',
        'pause'    => '<path d="M8 5v14M16 5v14"/>',
        'play'     => '<path d="M7 4l13 8-13 8z"/>',
        'download' => '<path d="M12 3v12M7 10l5 5 5-5M4 21h16"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'bio'      => '<rect x="5" y="3" width="14" height="18" rx="3"/><circle cx="12" cy="9" r="2"/><path d="M8 15h8M9 18h6"/>',
        'eye'      => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'search'   => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-5-5"/>',
        'x'        => '<path d="M6 6l12 12M18 6L6 18"/>',
        'users'    => '<circle cx="9" cy="8" r="3.5"/><path d="M2 21c0-3.5 3-5.5 7-5.5s7 2 7 5.5"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 15.5c2.5.6 4 2.2 4 5.5"/>',
        'flag'     => '<path d="M5 21V4M5 4h11l-2 4 2 4H5"/>',
        'ban'      => '<circle cx="12" cy="12" r="9"/><path d="M5.6 5.6l12.8 12.8"/>',
        'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
    ];
    return '<svg class="ic ' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$name] ?? '') . '</svg>';
}

/** Biểu đồ cột SVG cho lượt nhấp theo ngày. */
function svg_bars(array $daily): string
{
    $w = 760;
    $h = 240;
    $padL = 40;
    $padB = 28;
    $padT = 12;
    $n = max(1, count($daily));
    $max = 1;
    foreach ($daily as $d) {
        $max = max($max, $d['c']);
    }
    // Làm tròn trục Y cho đẹp
    $step = max(1, (int)ceil($max / 4));
    $top = $step * 4;
    $plotH = $h - $padB - $padT;
    $plotW = $w - $padL - 8;
    $bw = $plotW / $n;
    $barW = max(2, $bw * 0.68);
    $out = '<svg class="bars" viewBox="0 0 ' . $w . ' ' . $h . '" role="img" aria-label="Lượt nhấp theo ngày" preserveAspectRatio="xMidYMid meet">';
    for ($i = 0; $i <= 4; $i++) {
        $y = $padT + $plotH - ($plotH * $i / 4);
        $out .= '<line x1="' . $padL . '" x2="' . ($w - 8) . '" y1="' . round($y, 1) . '" y2="' . round($y, 1) . '" class="grid"/>';
        $out .= '<text x="' . ($padL - 8) . '" y="' . round($y + 4, 1) . '" text-anchor="end" class="tick">' . fmt_num($step * $i) . '</text>';
    }
    foreach ($daily as $i => $d) {
        $bh = $top > 0 ? ($plotH * $d['c'] / $top) : 0;
        $x = $padL + $i * $bw + ($bw - $barW) / 2;
        $y = $padT + $plotH - $bh;
        $label = date('d/m', strtotime($d['d']));
        $out .= '<g><title>' . $label . ': ' . fmt_num($d['c']) . ' lượt nhấp</title>';
        $out .= '<rect x="' . round($x, 1) . '" y="' . $padT . '" width="' . round($barW, 1) . '" height="' . $plotH . '" class="hit"/>';
        if ($d['c'] > 0) {
            $out .= '<rect x="' . round($x, 1) . '" y="' . round($y, 1) . '" width="' . round($barW, 1) . '" height="' . round(max($bh, 1.5), 1) . '" rx="2" class="bar"/>';
        }
        $out .= '</g>';
    }
    $labelEvery = max(1, (int)ceil($n / 8));
    foreach ($daily as $i => $d) {
        if ($i % $labelEvery === 0 || $i === $n - 1 && ($n - 1) % $labelEvery > $labelEvery / 2) {
            $x = $padL + $i * $bw + $bw / 2;
            $out .= '<text x="' . round($x, 1) . '" y="' . ($h - 8) . '" text-anchor="middle" class="tick">' . date('d/m', strtotime($d['d'])) . '</text>';
        }
    }
    return $out . '</svg>';
}

/** Phân trang đơn giản, giữ nguyên các tham số truy vấn khác. */
function pager(int $page, int $pages): string
{
    if ($pages <= 1) {
        return '';
    }
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $qs = $_GET;
    unset($qs['page']);
    $mk = function (int $p) use ($path, $qs) {
        return e($path . '?' . http_build_query($qs + ['page' => $p]));
    };
    $o = '<nav class="pager" aria-label="Phân trang">';
    if ($page > 1) {
        $o .= '<a class="btn btn-ghost btn-sm" href="' . $mk($page - 1) . '">← Trước</a>';
    }
    $o .= '<span class="muted">Trang ' . $page . ' / ' . $pages . '</span>';
    if ($page < $pages) {
        $o .= '<a class="btn btn-ghost btn-sm" href="' . $mk($page + 1) . '">Sau →</a>';
    }
    return $o . '</nav>';
}

function status_badge(string $st): string
{
    $map = ['on' => ['ok', 'Hoạt động'], 'off' => ['mute', 'Tạm dừng'], 'expired' => ['warn', 'Hết hạn'], 'limit' => ['warn', 'Hết lượt']];
    [$c, $t] = $map[$st] ?? ['mute', $st];
    return '<span class="badge badge-' . $c . '">' . $t . '</span>';
}
