@extends('layouts.app')

{{-- Dipindahkan dari CI3: views/admin/penjualan/laporan-penjualan.php --}}
@section('content')
<section class="content-header">
      <h1>
        Laporan Penjualan
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-shopping-cart"></i> Kelola Penjualan</a></li>
        <li class="active">Laporan Penjualan</li>
      </ol>
    </section>

    <section class="content">
      <div class="box box-warning">

        <div class="box-header with-border">
          <h3 class="box-title">Pilih Periode Rekap Penjualan</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <form role="form" action='{{ base_url('penjualan/laporan_penjualan_tampil') }}' method='post' target='_blank' autocomplete="off">
            @csrf

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Dari</label>
                  <select name="tgl1" id="tgl1"  required class="form-control">
    <option value="">Tgl*</option>
    @for ($t = 1; $t <= 31; $t++)
      @if (date('d') == $t)
        <option value='{{ $t }}' selected='{{ date('d') }}'>{{ $t }}</option>
      @else
        <option value='{{ $t }}'>{{ $t }}</option>
      @endif
    @endfor
    </select>
    <select name="bln1" id="bln1" required class="form-control">
    <option value="">Bulan*</option>
    @php $nama_bulan = array(1=>'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'); @endphp
    @for ($b = 1; $b <= 12; $b++)
      @if (date('m') == $b)
        <option value='{{ $b }}' selected='{{ date('m') }}'>{{ $nama_bulan[$b] }}</option>
      @else
        <option value='{{ $b }}'>{{ $nama_bulan[$b] }}</option>
      @endif
    @endfor
    </select>
    <select name="thn1" id="thn1" required class="form-control">
    <option value="">Tahun*</option>
    @for ($th = date('Y')-5; $th <= date('Y'); $th++)
      @if (date('Y') == $th)
        <option value='{{ $th }}' selected='{{ date('Y') }}'>{{ $th }}</option>
      @else
        <option value='{{ $th }}'>{{ $th }}</option>
      @endif
    @endfor
    </select>
                  <span class="help-block" id="pesanNama"></span>
            </div>

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Sampai</label>
                  <select name="tgl2" id="tgl2"  required class="form-control">
    <option value="">Tgl*</option>
    @for ($t = 1; $t <= 31; $t++)
      @if (date('d') == $t)
        <option value='{{ $t }}' selected='{{ date('d') }}'>{{ $t }}</option>
      @else
        <option value='{{ $t }}'>{{ $t }}</option>
      @endif
    @endfor
    </select>
    <select name="bln2" id="bln2" required class="form-control">
    <option value="">Bulan*</option>
    @php $nama_bulan = array(1=>'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'); @endphp
    @for ($b = 1; $b <= 12; $b++)
      @if (date('m') == $b)
        <option value='{{ $b }}' selected='{{ date('m') }}'>{{ $nama_bulan[$b] }}</option>
      @else
        <option value='{{ $b }}'>{{ $nama_bulan[$b] }}</option>
      @endif
    @endfor
    </select>
    <select name="thn2" id="thn2" required class="form-control">
    <option value="">Tahun*</option>
    @for ($th = date('Y')-5; $th <= date('Y'); $th++)
      @if (date('Y') == $th)
        <option value='{{ $th }}' selected='{{ date('Y') }}'>{{ $th }}</option>
      @else
        <option value='{{ $th }}'>{{ $th }}</option>
      @endif
    @endfor
    </select>
                  <span class="help-block" id="pesanNama"></span>
            </div>

          <button class="btn btn-app" type="submit" id="submit">
          <i class="fa fa-file-text-o"></i> Tampilkan
          </button>

          <button class="btn btn-app" type="reset">
          <i class="fa fa-refresh"></i> Ulangi
          </button>

          </form>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.row -->
    </section>
@endsection
