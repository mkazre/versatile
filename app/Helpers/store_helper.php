<?php

use App\Libraries\Auth;
use App\Libraries\Settings;

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Settings::get($key, $default);
    }
}

if (! function_exists('money')) {
    /** Format a ZAR amount: R1,234.50 */
    function money($amount, bool $cents = true): string
    {
        $amount = (float) $amount;
        $sym    = setting('currency_symbol', 'R');
        $neg    = $amount < 0 ? '-' : '';
        return $neg . $sym . number_format(abs($amount), $cents ? 2 : 0, '.', ',');
    }
}

if (! function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return Auth::user();
    }
}

if (! function_exists('is_admin')) {
    function is_admin(): bool
    {
        return Auth::isStaff();
    }
}

if (! function_exists('asset')) {
    /** Public asset URL with cache-busting version. */
    function asset(string $path): string
    {
        $file = FCPATH . ltrim($path, '/');
        $v    = is_file($file) ? filemtime($file) : '1';
        return base_url($path) . '?v=' . $v;
    }
}

if (! function_exists('media_url')) {
    /** Resolve a stored image/document path (local upload or absolute URL). */
    function media_url(?string $path): string
    {
        if (! $path) {
            return base_url('assets/img/placeholder.svg');
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        return base_url(ltrim($path, '/'));
    }
}

if (! function_exists('product_img')) {
    function product_img(?string $path, string $alt = '', string $class = '', string $loading = 'lazy'): string
    {
        $ph = base_url('assets/img/placeholder.svg');
        return '<img src="' . esc(media_url($path), 'attr') . '" alt="' . esc($alt, 'attr') . '" class="' . esc($class, 'attr')
            . '" loading="' . $loading . '" decoding="async" onerror="this.onerror=null;this.src=\'' . $ph . '\'">';
    }
}

if (! function_exists('provinces')) {
    function provinces(): array
    {
        return ['Gauteng', 'Western Cape', 'KwaZulu-Natal', 'Eastern Cape', 'Free State', 'Limpopo', 'Mpumalanga', 'North West', 'Northern Cape'];
    }
}

if (! function_exists('order_statuses')) {
    function order_statuses(): array
    {
        return [
            'pending'          => 'Pending',
            'awaiting_payment' => 'Awaiting payment',
            'processing'       => 'Processing',
            'ready'            => 'Ready for collection',
            'shipped'          => 'Shipped',
            'delivered'        => 'Delivered',
            'completed'        => 'Completed',
            'on_hold'          => 'On hold',
            'cancelled'        => 'Cancelled',
            'refunded'         => 'Refunded',
        ];
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $map = [
            'pending' => 'amber', 'awaiting_payment' => 'amber', 'on_hold' => 'amber', 'new' => 'blue',
            'processing' => 'blue', 'ready' => 'blue', 'shipped' => 'violet', 'sent' => 'violet',
            'delivered' => 'green', 'completed' => 'green', 'paid' => 'green', 'approved' => 'green', 'accepted' => 'green',
            'cancelled' => 'red', 'refunded' => 'grey', 'failed' => 'red', 'rejected' => 'red', 'declined' => 'red',
            'unpaid' => 'amber', 'partially_refunded' => 'grey',
        ];
        $label = order_statuses()[$status] ?? ucwords(str_replace('_', ' ', $status));
        return '<span class="badge badge-' . ($map[$status] ?? 'grey') . '">' . esc($label) . '</span>';
    }
}

if (! function_exists('payment_methods')) {
    function payment_methods(): array
    {
        return [
            'payfast' => 'Card / Instant EFT (PayFast)',
            'eft'     => 'Manual EFT (bank transfer)',
            'account' => 'Pay on account (30-day invoice)',
            'cod'     => 'Pay on collection',
        ];
    }
}

if (! function_exists('stars')) {
    function stars(float $rating, int $size = 14): string
    {
        $out = '<span class="stars" aria-label="' . number_format($rating, 1) . ' out of 5">';
        for ($i = 1; $i <= 5; $i++) {
            $fill = $rating >= $i ? 'full' : ($rating >= $i - 0.5 ? 'half' : 'empty');
            $out .= '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" class="star star-' . $fill . '"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg>';
        }
        return $out . '</span>';
    }
}

if (! function_exists('flash')) {
    function flash(): string
    {
        $out = '';
        foreach (['success', 'error', 'info'] as $type) {
            if ($msg = session()->getFlashdata($type)) {
                $out .= '<div class="alert alert-' . $type . '" role="alert">' . icon($type === 'success' ? 'check-circle' : ($type === 'error' ? 'alert' : 'info'), 18) . '<div>' . esc($msg) . '</div></div>';
            }
        }
        if ($errors = session()->getFlashdata('errors')) {
            $out .= '<div class="alert alert-error" role="alert">' . icon('alert', 18) . '<div><ul>';
            foreach ((array) $errors as $e) {
                $out .= '<li>' . esc($e) . '</li>';
            }
            $out .= '</ul></div></div>';
        }
        return $out;
    }
}

if (! function_exists('time_ago')) {
    function time_ago(?string $datetime): string
    {
        if (! $datetime) {
            return '—';
        }
        $diff = time() - strtotime($datetime);
        if ($diff < 60) {
            return 'just now';
        }
        foreach ([31536000 => 'year', 2592000 => 'month', 604800 => 'week', 86400 => 'day', 3600 => 'hour', 60 => 'minute'] as $secs => $unit) {
            if ($diff >= $secs) {
                $n = (int) floor($diff / $secs);
                return $n . ' ' . $unit . ($n > 1 ? 's' : '') . ' ago';
            }
        }
        return '';
    }
}

if (! function_exists('fmt_date')) {
    function fmt_date(?string $datetime, string $format = 'j M Y'): string
    {
        return $datetime ? date($format, strtotime($datetime)) : '—';
    }
}

if (! function_exists('now_dt')) {
    function now_dt(): string
    {
        return date('Y-m-d H:i:s');
    }
}

if (! function_exists('log_activity')) {
    function log_activity(string $action, ?string $entity = null, ?int $entityId = null, $details = null): void
    {
        try {
            model('ActivityModel')->insert([
                'user_id'    => Auth::id(),
                'action'     => $action,
                'entity'     => $entity,
                'entity_id'  => $entityId,
                'details'    => is_array($details) ? json_encode($details) : $details,
                'ip_address' => service('request')->getIPAddress(),
                'created_at' => now_dt(),
            ]);
        } catch (Throwable $e) {
            log_message('error', 'Activity log failed: ' . $e->getMessage());
        }
    }
}

if (! function_exists('icon')) {
    /** Inline stroke icon set (Lucide-style paths). */
    function icon(string $name, int $size = 20, string $class = ''): string
    {
        static $paths = [
            'cart'         => '<path d="M3 3h2l2.4 12.4a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/>',
            'user'         => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
            'heart'        => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/>',
            'search'       => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
            'menu'         => '<path d="M4 6h16M4 12h16M4 18h16"/>',
            'x'            => '<path d="M18 6 6 18M6 6l12 12"/>',
            'plus'         => '<path d="M12 5v14M5 12h14"/>',
            'minus'        => '<path d="M5 12h14"/>',
            'trash'        => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/>',
            'truck'        => '<path d="M1 3h15v13H1zM16 8h4l3 3v5h-7"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
            'shield'       => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
            'file'         => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h6"/>',
            'download'     => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>',
            'droplet'      => '<path d="M12 2.7 6.3 8.3a8 8 0 1 0 11.4 0z"/>',
            'calculator'   => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h4"/>',
            'clipboard'    => '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2M9 12h6M9 16h6"/>',
            'box'          => '<path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4a2 2 0 0 0 1-1.7z"/><path d="M3.3 7 12 12l8.7-5M12 22V12"/>',
            'repeat'       => '<path d="m17 1 4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14M7 23l-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>',
            'list'         => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
            'compare'      => '<path d="M16 3h5v5M4 20 21 3M21 16v5h-5M15 15l6 6M4 4l5 5"/>',
            'star'         => '<path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
            'check'        => '<path d="M20 6 9 17l-5-5"/>',
            'check-circle' => '<path d="M22 11.1V12a10 10 0 1 1-5.9-9.1"/><path d="M22 4 12 14l-3-3"/>',
            'alert'        => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>',
            'info'         => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>',
            'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
            'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
            'chevron-left' => '<path d="m15 18-6-6 6-6"/>',
            'arrow-right'  => '<path d="M5 12h14M12 5l7 7-7 7"/>',
            'phone'        => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
            'mail'         => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/>',
            'map-pin'      => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
            'clock'        => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
            'building'     => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>',
            'tag'          => '<path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8z"/><circle cx="7" cy="7" r="1.5"/>',
            'percent'      => '<path d="M19 5 5 19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
            'bell'         => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a1.9 1.9 0 0 0 3.4 0"/>',
            'eye'          => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
            'grid'         => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
            'home'         => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/>',
            'chart'        => '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>',
            'users'        => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
            'settings'     => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>',
            'inbox'        => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.8 4H7.2a2 2 0 0 0-1.7 1.1z"/>',
            'logout'       => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
            'edit'         => '<path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
            'upload'       => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/>',
            'printer'      => '<path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
            'external'     => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/>',
            'activity'     => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
            'sparkles'     => '<path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3z"/>',
            'zap'          => '<path d="M13 2 3 14h9l-1 8 10-12h-9z"/>',
            'flask'        => '<path d="M9 3h6M10 3v6L4 19a2 2 0 0 0 1.7 3h12.6a2 2 0 0 0 1.7-3L14 9V3"/><path d="M7 15h10"/>',
            'spray'        => '<path d="M3 3h.01M7 5h.01M11 7h.01M3 7h.01M7 9h.01M3 11h.01"/><rect x="15" y="5" width="4" height="3"/><path d="m19 8 3 3v9a2 2 0 0 1-2 2h-6a2 2 0 0 1-2-2v-7a4 4 0 0 1 4-4"/>',
            'utensils'     => '<path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2M7 2v20M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"/>',
            'hand'         => '<path d="M18 11V6a2 2 0 0 0-4 0M14 10V4a2 2 0 0 0-4 0v2M10 10.5V6a2 2 0 0 0-4 0v8"/><path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.9-6-2.4l-3.6-3.6a2 2 0 0 1 2.8-2.8L7 15"/>',
            'wrench'       => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z"/>',
            'credit-card'  => '<rect x="1" y="4" width="22" height="16" rx="2"/><path d="M1 10h22"/>',
            'lock'         => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
            'filter'       => '<path d="M22 3H2l8 9.5V19l4 2v-8.5z"/>',
            'package-check' => '<path d="m16 16 2 2 4-4"/><path d="M21 10V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l2-1.1M3.3 7 12 12l8.7-5M12 22V12"/>',
        ];
        $p = $paths[$name] ?? $paths['info'];
        return '<svg class="icon ' . $class . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
    }
}
