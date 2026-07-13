<?php

if (!function_exists('page_url')) {
    function page_url($page = '') {
        $page = trim((string) $page, '/');

        if ($page === '' || $page === 'home') {
            return url('');
        }

        return url($page);
    }
}

if (!function_exists('is_page_current')) {
    function is_page_current($page, $page_current = '') {
        $page         = trim((string) $page, '/');
        $page_current = trim((string) $page_current, '/');

        if ($page === '') {
            $page = 'home';
        }

        if ($page_current === '') {
            $page_current = 'home';
        }

        return $page === $page_current;
    }
}

if (!function_exists('active_class')) {
    function active_class($page, $page_current = '') {
        return is_page_current($page, $page_current) ? 'active' : '';
    }
}
