@extends('layouts.app')

{{-- Dipindahkan dari CI3: views/admin/pembelian/toko-input.php --}}
@section('content')
<section class="content-header">
      <h1>
        Input Toko
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-arrow-down"></i> Pembelian</a></li>
        <li class="active">Toko</li>
      </ol>
    </section>

    <section class="content">
      <div class="box box-warning">
        <div class="box-header with-border">
          <h3 class="box-title">Masukkan Data</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <form role="form" action="{{ base_url('pembelian/toko_simpan') }}" method="post" autocomplete="off">
            @csrf
            <!-- text input -->
            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> ID Toko</label>
                  <input type="text" name="kode" id="kode" class="form-control" maxlength="32" placeholder="ID Toko" value="{{ $kode }}" readonly>
                  <span class="help-block" id="pesanNama"></span>
            </div>

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Nama Toko</label>
                  <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama Toko" autofocus="autofocus" required  maxlength="100">
                  <span class="help-block" id="pesanNama"></span>
            </div>

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Alamat</label>
                  <textarea name="alamat" id="alamat" class="form-control" placeholder="Alamat" required ></textarea>
                  <span class="help-block" id="pesanNama"></span>
            </div>

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> No HP</label>
                  <input type="text" name="no_hp" id="no_hp" class="form-control" placeholder="No HP" required  maxlength="15" >
                  <span class="help-block" id="pesanNama"></span>
            </div>

          <button class="btn btn-app" type="submit" id="submit">
          <i class="fa fa-save"></i> Simpan
          </button>

          <button class="btn btn-app" type="button" onClick="self.history.back()">
          <i class="fa fa-arrow-left"></i> Kembali
          </button>

          </form>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.row -->
    </section>
@endsection
