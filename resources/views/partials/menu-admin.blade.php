{{-- Menu Owner (semua), Admin dan Gudang. Hak akses URL-nya diatur di routes/web.php. --}}
@php
    $level = auth()->user()->level;
    $menu = [
        'produksi' => ['icon' => 'fa-cogs', 'label' => 'Kelola Produksi', 'level' => ['Owner', 'Admin'], 'items' => [
            'kain' => 'Data Kain',
            'pemotong' => 'Data Pemotong',
            'penjahit' => 'Data Penjahit',
            'produksi' => 'Buat Produksi Baru',
            'daftar-produksi' => 'Daftar Produksi',
            'laporan-produksi' => 'Laporan Laba Produksi',
        ]],
        'pembelian' => ['icon' => 'fa-arrow-down', 'label' => 'Kelola Pembelian', 'level' => ['Owner', 'Gudang'], 'items' => [
            'toko' => 'Toko',
            'pembelian' => 'Transaksi Pembelian',
            'laporan-pembelian' => 'Laporan Pembelian',
        ]],
        'barang' => ['icon' => 'fa-cube', 'label' => 'Kelola Data Barang', 'level' => ['Owner', 'Admin', 'Gudang'], 'items' => [
            'barang' => 'Data Barang',
            'barang-masuk' => 'Daftar Barang Masuk',
            'barang-keluar' => 'Daftar Barang Keluar',
            'stok-barang' => 'Stok Barang',
            'laporan-stok' => 'Laporan Stok',
        ]],
        'penjualan' => ['icon' => 'fa-shopping-cart', 'label' => 'Kelola Penjualan', 'level' => ['Owner', 'Admin'], 'items' => [
            'pelanggan' => 'Pelanggan',
            'penjualan' => 'Buat Penjualan Baru',
            'daftar-penjualan' => 'Daftar Penjualan',
            'laporan-penjualan' => 'Laporan Penjualan',
        ]],
        'akun' => ['icon' => 'fa-user', 'label' => 'Akun', 'level' => [$level], 'items' => [
            'ganti-password' => 'Ganti Password',
            'tentang-software' => 'Tentang Software',
            'logout' => 'Logout',
        ]],
    ];
    $menu = array_filter($menu, fn ($m) => in_array($level, $m['level'], true));
    if ($level === 'Admin') {
        unset($menu['barang']['items']['barang-masuk'], $menu['barang']['items']['barang-keluar'], $menu['penjualan']['items']['pelanggan']);
    }
@endphp
<aside class="main-sidebar">
  <section class="sidebar">
    <div class="user-panel">
      <div class="pull-left image">
        <img src="{{ asset('assets/dist/img/kasir.jpg') }}" class="img-circle" alt="User Image">
      </div>
      <div class="pull-left info">
        <p>{{ $level }}</p>
        <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
      </div>
    </div>
    <ul class="sidebar-menu" data-widget="tree">
      <li class="header">MENU UTAMA</li>
      @include('partials.menu-tree', ['menu' => $menu, 's1' => request()->segment(1), 's2' => request()->segment(2)])
    </ul>
  </section>
</aside>
