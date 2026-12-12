<?php // Page top. Set $page_title before including this file. ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo h($page_title); ?> · University Database</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="wrap">
        <a class="brand" href="index.php">University Database</a>
    </div>
</header>
<main class="wrap">
<?php if (basename($_SERVER['PHP_SELF']) !== 'index.php'): ?>
    <a class="back-button" href="index.php">&larr; Back</a>
<?php endif; ?>
