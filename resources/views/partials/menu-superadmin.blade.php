@php
    $s1 = request()->segment(1);
    $s2 = request()->segment(2);
    $menu = [
        'setting' => ['icon' => 'fa-cog', 'label' => 'Setting', 'items' => [
            'langganan' => 'Langganan',
            'setting-backup' => 'Setting Backup',
            'setting-maintenance' => 'Mode Perawatan',
        ]],
        'akun' => ['icon' => 'fa-user', 'label' => 'Akun', 'items' => [
            'ganti-password' => 'Ganti Password',
            'tentang-software' => 'Tentang Software',
            'logout' => 'Logout',
        ]],
    ];
@endphp
<aside class="main-sidebar">
  <section class="sidebar">
    <div class="user-panel">
      <div class="pull-left image">
        <img src="{{ asset('assets/foto/developer.jpg') }}" class="img-circle" alt="User Image">
      </div>
      <div class="pull-left info">
        <p>{{ auth()->user()->level }}</p>
        <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
      </div>
    </div>
    <ul class="sidebar-menu" data-widget="tree">
      <li class="header">MENU UTAMA</li>
      @include('partials.menu-tree', ['menu' => $menu, 's1' => $s1, 's2' => $s2])
    </ul>
  </section>
</aside>
