<?php
$page_title   = $page_title ?? (brand('company_name_upper') . ' — ' . brand('tagline'));
$page_current = $page_current ?? 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,700;1,300&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/tailwind.css'); ?>">
<link rel="stylesheet" href="<?= asset('css/style.css'); ?>">
<link rel="stylesheet" href="<?= asset('css/font.css'); ?>">
<link rel="stylesheet" href="<?= asset('css/responsive.css'); ?>">
</head>
<body class="bg-neutral-950 text-neutral-100" data-page="<?= htmlspecialchars($page_current, ENT_QUOTES, 'UTF-8'); ?>">

<div id="cursor-dot"></div>
<div id="cursor-ring"></div>

<?php component('header', ['page_current' => $page_current]); ?>
<?php component('header-mobile'); ?>
