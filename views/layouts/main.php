<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Товары и гарантии') ?> · <?= APP_NAME ?></title>
<link rel="stylesheet" href="/assets/css/style.css">
<script defer src="/assets/js/app.js"></script>
</head>
<body>
<?php View::partial('header'); ?>
<main><?= $content ?></main>
<?php View::partial('footer'); ?>
</body>
</html>
