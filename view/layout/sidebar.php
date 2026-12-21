<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="index3.html" class="brand-link">
    <img src="<?= base_url() ?>AdminLTE-3.2.0-rc/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">AdminLTE 3</span>
  </a>
  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
      <img src="<?= base_url('foto.jpg')?>" class="img-circle elevation-2" alt="foto.jpg">
      </div>
      <div class="info">
        <a href="#" class="d-block"><?= 'User: ' . $nm_user ?></a>
      </div>
    </div>

    <div class="form-inline">
      <div class="input-group" data-widget="sidebar-search">
        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-sidebar">
            <i class="fas fa-search fa-fw"></i>
          </button>
        </div>
      </div>
    </div>

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        
        <!-- 1. MASTER DATA -->
        <li class="nav-item menu-open">
          <a href="#" class="nav-link active">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>
              Master Data
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?= base_url('c_master/Mobil_C/index') ?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Data Mobil</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= base_url('c_master/Penyewa_C061/index') ?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Data Penyewa </p>
              </a>
            </li>
          </ul>
        </li>

        <!-- 2. TRANSAKSI -->
        <li class="nav-item menu-open">
          <a href="#" class="nav-link active">
            <i class="nav-icon fas fa-exchange-alt"></i>
            <p>
              Transaksi
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?= base_url('c_shop/Sewa_C/admin_index') ?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Data Sewa</p>
              </a>
            </li>
            <!-- ===== INI YANG DITAMBAHIN, SESUAI SLIDE ===== -->
            <li class="nav-item">
              <a href="<?= base_url('c_shop/Sewa_C/data_bayar') ?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Data Pembayaran</p>
              </a>
            </li>
            <!-- ===== SAMPAI SINI ===== -->
            <!-- INI YANG DIBENERIN KAK - DARI href="#" JADI KE Kembali_C/index KAYAK DOSEN -->
            <li class="nav-item">
              <a href="<?= base_url('c_master/Kembali_C/index') ?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Data Kembali</p>
              </a>
            </li>
            <!-- SAMPAI SINI YANG DIBENERIN -->
            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Data Denda</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- 3. LAPORAN -->
        <li class="nav-item menu-open">
          <a href="#" class="nav-link active">
            <i class="nav-icon fas fa-chart-bar"></i>
            <p>
              Laporan
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Laporan Kembali</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- 4. LOGOUT -->
        <li class="nav-item">
          <a href="<?= base_url('?url=c_master/Mobil_C/keluar') ?>" class="nav-link">
            <i class="nav-icon fas fa-th"></i>
            <p>
              Logout
            </p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>