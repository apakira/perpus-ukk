<div class="container-fluid">
    <div class="row">

        <div class="col-md-3 col-lg-2 px-0 bg-white shadow-sm sidebar-fixed">
            <div class="p-4">
                <p class="text-muted small font-weight-bold text-uppercase mb-3 text-center" style="letter-spacing: 1.5px; font-size: 11px;">
                    Menu
                </p>
                
                <ul class="nav flex-column align-items-center">
                    <li class="nav-item mb-2 w-100">
                        <a class="nav-link side-link <?= ($this->uri->segment(1)=='dashboard')?'active':'' ?>" 
                           href="<?= site_url('dashboard') ?>">
                            <i class="fas fa-th-large"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item mb-2 w-100">
                        <a class="nav-link side-link <?= ($this->uri->segment(1)=='buku')?'active':'' ?>" 
                           href="<?= site_url('buku') ?>">
                            <i class="fas fa-book"></i> Katalog Buku
                        </a>
                    </li>

                    <li class="nav-item mb-2 w-100">
                        <a class="nav-link side-link <?= ($this->uri->segment(1)=='anggota')?'active':'' ?>" 
                           href="<?= site_url('anggota') ?>">
                            <i class="fas fa-users"></i> Data Anggota
                        </a>
                    </li>

                    <li class="nav-item mb-2 w-100">
                        <a class="nav-link side-link <?= ($this->uri->segment(1)=='transaksi')?'active':'' ?>" 
                           href="<?= site_url('transaksi') ?>">
                            <i class="fas fa-exchange-alt"></i> Transaksi
                        </a>
                    </li>

                    <li class="nav-item mb-2 w-100">
                        <a class="nav-link side-link <?= ($this->uri->segment(1)=='laporan')?'active':'' ?>" 
                           href="<?= site_url('laporan') ?>">
                            <i class="fas fa-file-invoice"></i> Laporan
                        </a>
                    </li>
                </ul>

                <hr class="my-4" style="border-top: 1px solid #f1f1f1;">
                
                <ul class="nav flex-column align-items-center w-100 px-1">
                    <li class="nav-item w-100">
                        <a class="nav-link side-link text-danger logout-hover" href="<?= site_url('auth/logout') ?>" onclick="return confirm('Logout dari sistem?')">
                            <i class="fas fa-power-off"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-md-9 col-lg-10 pt-4 bg-light" style="min-height: 100vh;">

<style>
    .sidebar-fixed {
        position: sticky;
        top: 0;
        height: 100vh;
        border-right: 1px solid #edf2f9;
        z-index: 100;
    }

    /* Styling Link Sidebar dibuat ke Tengah */
    .side-link {
        color: #5e6e82;
        font-weight: 600;
        padding: 12px 18px;
        border-radius: 12px;
        transition: all 0.2s ease-in-out;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        justify-content: center; /* Konten di tengah */
        gap: 10px; /* Jarak antara ikon dan teks */
    }

    .side-link i {
        font-size: 1.1rem;
        width: auto;
    }

    .side-link:hover {
        background-color: #f8faff;
        color: #007bff;
        text-decoration: none;
        /* Padding tetap konsisten agar tidak goyang saat hover */
    }

    .side-link.active {
        background-color: #007bff;
        color: white !important;
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.25);
    }

    .logout-hover:hover {
        background-color: #fff5f5 !important;
        color: #e63757 !important;
    }

    .px-0 { padding-left: 0; padding-right: 0; }
</style>