<?php

function app_base_path() {
  $host = $_SERVER['HTTP_HOST'] ?? '';

  if (preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $host) === 1) {
    return '/enotechentertainment';
  }

  return '';
}

define('BASE_PATH', app_base_path());

function url($path = '') {
    return BASE_PATH . '/' . ltrim($path, '/');
}

function layout($file, $data = []) {
    extract($data, EXTR_SKIP);
    include __DIR__ . "/../views/layout/$file.php";
}

function component($file, $data = []) {
    extract($data);
    include __DIR__ . "/../views/components/$file.php";
}

function branding() {
    static $branding = null;

    if ($branding !== null) {
        return $branding;
    }

    $defaults = [
        'company_name'       => 'ENOTECH Music Group',
        'company_name_upper' => 'ENOTECH MUSIC GROUP',
        'brand_short'        => 'ENOTECH',
        'brand_wordmark'     => 'ENOTECH',
        'tagline'            => 'Music Without Limits',
        'email_general'      => 'hello@enotechmusicgroup.com',
        'email_booking'      => 'booking@enotechmusicgroup.com',
        'legal_name'         => 'ENOTECH Music Group',
        'copyright_year'     => date('Y'),
        'location'           => 'Kuala Lumpur, Malaysia',
    ];

    $branding_path = __DIR__ . '/branding.php';
    $custom        = is_file($branding_path) ? require $branding_path : [];

    if (!is_array($custom)) {
        $custom = [];
    }

    $branding = array_merge($defaults, $custom);

    return $branding;
}

function brand($key, $default = '') {
    $branding = branding();
    $value    = $branding[$key] ?? $default;

    return is_string($value) ? $value : (string) $value;
}

function asset($path = '') {
    $relative_path = 'assets/' . ltrim($path, '/');
    $absolute_path = __DIR__ . '/../' . $relative_path;
    $version       = is_file($absolute_path) ? (string) filemtime($absolute_path) : '';

    return BASE_PATH . '/' . $relative_path . ($version !== '' ? '?v=' . $version : '');
}
