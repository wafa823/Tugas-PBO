<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? $title : 'Rental Kamera' ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>//assets/css/style.css">

<header>
    <nav class="navbar">
        <a href="<?= BASE_URL; ?>" class="nav-brand">RentCam</a>
        <ul class="nav-links">
            <li><a href="<?= BASE_URL; ?>">Home</a></li>
            <li><a href="<?= BASE_URL; ?>/camera/list">Kamera</a></li>

            <?php if (isset($_SESSION['user'])): ?>
                <li><a href="<?= BASE_URL; ?>/auth/logout">Logout</a></li>
            <?php else: ?>
                <li><a href="<?= BASE_URL; ?>/auth/login">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>
