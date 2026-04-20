<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaan</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
</head>
<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="bg-dark text-white p-3" style="width:220px; min-height:100vh;">
        <?php $this->load->view('user/sidebar'); ?>
    </div>

    <!-- CONTENT -->
    <div class="flex-grow-1 p-4">
        <?php $this->load->view($content); ?>
    </div>

</div>

</body>
</html>