<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand b { color: #fff; letter-spacing: 1px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url() ?>">
            <i class="fas fa-book-reader"></i> <b>Perpustakaan</b>
        </a>
        
        <div class="ml-auto">
            <?php if($this->session->userdata('login')): ?>
                <a href="<?= site_url('dashboard') ?>" class="btn btn-light btn-sm font-weight-bold">Dashboard</a>
                <a href="<?= site_url('auth/logout') ?>" class="btn btn-danger btn-sm ml-2">Logout</a>
            <?php else: ?>
                <a href="<?= site_url('auth') ?>" class="btn btn-outline-light btn-sm mr-2">Login</a>
                <a href="<?= site_url('auth/register') ?>" class="btn btn-light btn-sm text-primary font-weight-bold">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container">