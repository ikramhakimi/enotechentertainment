<?php

$page_title   = $page_title ?? (brand('company_name_upper') . ' — ' . brand('tagline'));
$page_current = $page_current ?? 'home';

layout('layout-start', ['page_title' => $page_title, 'page_current' => $page_current]);
echo $content ?? '';
component('footer');
layout('layout-end');
