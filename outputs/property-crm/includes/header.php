<?php

$pageTitle = $pageTitle ?? 'Property Sales CRM';
$user = current_user();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="app-shell">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="main">
        <header class="topbar">
            <button class="icon-button mobile-menu" data-menu-toggle aria-label="Open navigation">☰</button>
            <div>
                <p class="eyebrow">Welcome back</p>
                <h1><?= e($pageTitle) ?></h1>
            </div>
            <form class="global-search" method="get" action="/customers/index.php">
                <input type="search" name="q" placeholder="Search customers, phone, email">
            </form>
            <div class="user-pill">
                <span><?= e($user['name'] ?? 'Guest') ?></span>
                <small><?= e($user['role'] ?? '') ?></small>
            </div>
        </header>
        <section class="content">
