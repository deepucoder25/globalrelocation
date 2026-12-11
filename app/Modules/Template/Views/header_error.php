<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Page not found | <?= esc(site('company3')) ?></title>
<meta name="robots" content="noindex, follow">
<meta name="theme-color" content="<?= site('themeColor') ?>">
<link rel="icon" type="image/png" href="<?= base_url('assets/img/logo/favicon.png') ?>">
<?php foreach (['css/bootstrap.min.css', 'css/style.css'] as $css): ?>
<link rel="stylesheet" href="<?= base_url("assets/{$css}") ?>?v=<?= filemtime(FCPATH . "assets/{$css}") ?>">
<?php endforeach ?>
</head>
<body>
<a class="visually-hidden-focusable" href="#main">Skip to content</a>
