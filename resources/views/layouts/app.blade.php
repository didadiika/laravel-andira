@php
    $user = auth()->user();
    $superadmin = $user?->isSuperadmin();
@endphp
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $superadmin ? 'Andira' : 'Andira Fashion' }} | {{ $user?->level }}@hasSection('title') - @yield('title')@endif</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!--CSS Global-->
  <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bower_components/font-awesome/css/font-awesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bower_components/Ionicons/css/ionicons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/dist/css/skins/_all-skins.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/dist/css/source-sans-pro.css') }}">
  <!--CSS Halaman-->
  <link rel="stylesheet" href="{{ asset('assets/bower_components/select2/dist/css/select2.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/dist/css/AdminLTE.min.css') }}">
  @stack('styles')

  <script src="{{ asset('assets/bower_components/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/dist/js/uang.js') }}"></script>
  <script src="{{ asset('assets/dist/js/JsBarcode.all.min.js') }}"></script>
  <script>
    // Semua request AJAX (POST) otomatis membawa token CSRF Laravel.
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    function backup_db(){
      $.ajax({
        url: "{{ route('backup') }}",
        type: "POST",
        data: {},
        success: function(){ console.log("Berhasil Auto Backup DB"); },
        error: function(){ console.log("Gagal Auto Backup DB"); }
      });
    }
    setTimeout(function(){ backup_db(); }, 100);      /* 0,1 detik */
    setInterval(function(){ backup_db(); }, 300000);  /* 5 menit */
  </script>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
    <a href="{{ url('/home') }}" class="logo">
      <span class="logo-mini">{!! $superadmin ? 'ADF' : '<b>A</b>FS' !!}</span>
      <span class="logo-lg"><b>Andira</b> FASHION</span>
    </a>
    <nav class="navbar navbar-static-top">
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>
    </nav>
  </header>

  @include($superadmin ? 'partials.menu-superadmin' : 'partials.menu-admin')

  <div class="content-wrapper">
    @if ($errors->any())
      <div class="callout callout-danger" style="margin:15px">
        @foreach ($errors->all() as $pesan)
          <div>{{ $pesan }}</div>
        @endforeach
      </div>
    @endif
    @yield('content')
  </div>

  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 3.0.0 (Laravel)
    </div>
    <strong>Copyright &copy; {{ date('Y') }} <a href="https://www.pausmenari.com" target="_blank">Paus Menari Developer by Dika</a>.</strong> All rights
    reserved.
  </footer>
</div>

<!--JavaScript Global-->
<script src="{{ asset('assets/bower_components/jquery-ui/jquery-ui.min.js') }}"></script>
<script>$.widget.bridge('uibutton', $.ui.button);</script>
<script src="{{ asset('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/jquery-slimscroll/jquery.slimscroll.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/fastclick/lib/fastclick.js') }}"></script>
<script src="{{ asset('assets/dist/js/adminlte.min.js') }}"></script>

<!--JavaScript Halaman-->
<script src="{{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/select2/dist/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/moment/min/moment.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/autoNumeric/autoNumeric.min.js') }}"></script>
<script>
  $(function () {
    // Pencarian pelanggan & barang dari server (halaman penjualan)
    function select2Cari(selector, placeholder, url, kunci) {
      var batas = 10;
      return $(selector).select2({
        minimumInputLength: 2,
        language: { inputTooShort: function () { return 'Ketik minimum 2 huruf'; } },
        allowClear: true,
        placeholder: placeholder,
        ajax: {
          dataType: 'json',
          url: url,
          delay: 100,
          data: function (params) {
            return { cari: params.term || '', page: params.page || 1, batas: batas };
          },
          processResults: function (response, params) {
            params.page = params.page || 1;
            return {
              results: response[kunci],
              pagination: { more: (params.page * batas) < response.count_filtered }
            };
          },
          cache: true
        }
      });
    }
    select2Cari('#id_pelanggan', 'Masukkan Nama Pelanggan', "{{ url('penjualan/pelanggan_cari') }}", 'pelanggan');
    select2Cari('#id_barang', 'Masukkan Nama Barang', "{{ url('penjualan/barang_cari') }}", 'barang')
      .on('select2:select', function () { showBarang_id(); hitungTotal(); });

    $('#example1').DataTable();
    $('#example2').DataTable({
      'paging': false, 'lengthChange': false, 'searching': false,
      'ordering': true, 'info': true, 'autoWidth': false
    });
    $('#example3').DataTable({ 'paging': false });

    $('#tgl').datepicker({ autoclose: true });
    $('#datepicker').datepicker({ autoclose: true, todayHighlight: true });
  });
</script>
@stack('scripts')
</body>
</html>
