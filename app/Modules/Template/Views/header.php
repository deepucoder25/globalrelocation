<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($page['title']) ?></title>
<meta name="description" content="<?= esc($page['description']) ?>">
<meta name="robots" content="<?= $page['robots'] ?>">
<link rel="canonical" href="<?= current_url() ?>">
<?php $ogImage = $page['imageUrl'] ?? base_url('assets/img/' . ($page['image'] ?? 'relocation-and-logistics-truck') . '.webp') ?>
<meta property="og:type" content="<?= $page['ogType'] ?? 'website' ?>">
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="<?= esc(site('company3')) ?>">
<meta property="og:title" content="<?= esc($page['title']) ?>">
<meta property="og:description" content="<?= esc($page['description']) ?>">
<meta property="og:url" content="<?= current_url() ?>">
<meta property="og:image" content="<?= esc($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="<?= site('themeColor') ?>">
<link rel="icon" type="image/png" href="<?= base_url('assets/img/logo/favicon.png') ?>">
<link rel="preload" href="<?= base_url('assets/fonts/manrope.woff2') ?>" as="font" type="font/woff2" crossorigin>
<?php foreach (['css/bootstrap.min.css', 'css/style.css'] as $css): ?>
<link rel="stylesheet" href="<?= base_url("assets/{$css}") ?>?v=<?= filemtime(FCPATH . "assets/{$css}") ?>">
<?php endforeach ?>
<script type="application/ld+json"><?= $page['schema'] ?></script>
</head>
<body>
<a class="visually-hidden-focusable" href="#main">Skip to content</a>
