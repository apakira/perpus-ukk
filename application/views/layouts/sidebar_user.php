<div class="container-fluid">
    <div class="row">

        <div class="col-md-3 col-lg-2 px-0 bg-white shadow-sm sidebar-fixed">
            <div class="p-4">
                <p class="text-muted small font-weight-bold text-uppercase mb-3 text-center" style="letter-spacing: 1.5px; font-size: 11px;">Menu</p>
                
                <ul class="nav flex-column align-items-center">
                    <li class="nav-item mb-2 w-100">
                        <a class="nav-link side-link <?= ($this->uri->segment(2)=='dashboard')?'active':'' ?>" 
                           href="<?= site_url('user/dashboard') ?>">
                            <i class="fas fa-th-large mr-2"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item mb-2 w-100">
                        <a class="nav-link side-link <?= ($this->uri->segment(2)=='buku')?'active':'' ?>" 
                           href="<?= site_url('user/buku') ?>">
                            <i class="fas fa-book mr-2"></i> Katalog Buku
                        </a>
                    </li>

                    <li class="nav-item mb-2 w-100">
                        <a class="nav-link side-link <?= ($this->uri->segment(2)=='transaksi')?'active':'' ?>" 
                           href="<?= site_url('user/transaksi') ?>">
                            <i class="fas fa-history mr-2"></i> Transaksi Saya
                        </a>
                    </li>

                    <li class="nav-item mb-2 w-100">
                        <a class="nav-link side-link <?= ($this->uri->segment(2)=='profile')?'active':'' ?>" 
                           href="<?= site_url('user/profile') ?>">
                            <i class="fas fa-user-circle mr-2"></i> Profile
                        </a>
                    </li>
                </ul>

                <hr class="my-4" style="border-top: 1px solid #f1f1f1;">
                
                <ul class="nav flex-column align-items-center w-100">
                    <li class="nav-item w-100">
                        <a class="nav-link side-link text-danger logout-hover" href="<?= site_url('auth/logout') ?>" onclick="return confirm('Yakin ingin keluar?')">
                            <i class="fas fa-power-off mr-2"></i> Logout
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

    .side-link {
        color: #5e6e82;
        font-weight: 600;
        padding: 12px 18px;
        border-radius: 12px;
        transition: all 0.2s ease-in-out;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        
        /* INI KUNCI UNTUK KE TENGAH */
        justify-content: center; 
        text-align: center;
    }

    .side-link i {
        /* Ikon width auto supaya nempel dengan teks saat di tengah */
        width: auto; 
        font-size: 1.1rem;
    }

    .side-link:hover {
        background-color: #f8faff;
        color: #007bff;
        text-decoration: none;
        /* Padding left kita hapus supaya tidak geser saat di tengah */
        padding-left: 18px; 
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