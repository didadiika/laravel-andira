@extends('layouts.app')

{{-- Dipindahkan dari CI3: views/admin/penjualan/penjualan-update-kirim.php --}}
@section('content')
<script>
    function showKode(){
        var tanggal = $("#tgl").val();

        $.ajax({
            url:"{{ base_url('penjualan/show_kode_penjualan') }}",
            type:"POST",
            data:{"tanggal":tanggal},
            success:function(response){
                $("#no_nota").val(response);

            },
            error:function(){ alert("AJAX Gagal"); }
        });
    }

    function showPelanggan_id(){
        var id_pelanggan = $("#id_pelanggan").val();

        $.ajax({
            url:"{{ base_url('penjualan/show_pelanggan_id') }}",
            type:"POST",
            data:{"id_pelanggan":id_pelanggan},
            success:function(response){

                var pelanggan = JSON.parse(response);
                $("#alamat").val(pelanggan.alamat);
                $("#kota").val(pelanggan.kota);
                $("#no_hp").val(pelanggan.no_hp);
            },
            error:function(){ alert("AJAX Gagal"); }
        });
    }
    </script>

    <section class="content-header">
      <h1>
        Update Info Pengiriman
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-shopping-cart"></i> Kelola Penjualan</a></li>
        <li class="active">Daftar Penjualan</li>
      </ol>
    </section>

    <section class="content">

<div class="box">
<div class="box-header with-border">
          <h3 class="box-title">Masukkan Data</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
        @foreach ($penjualan as $r)
          <form role="form" action="{{ base_url('penjualan/penjualan_simpan_pengiriman/'.$r->id_penjualan) }}" method="post" autocomplete="off">
            @csrf
              <!-- text input -->
              <input type="hidden" name="id_user" value="{{ auth()->id() }}">
            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Tanggal Order</label>
                  <input type="text" name="tanggal" class="form-control" maxlength="20" required="true" placeholder="Tanggal" value="{{ tgl_db($r->tanggal) }}" readonly>
                  <span class="help-block" id="pesanNama"></span>
            </div>

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> No Nota</label>
                  <input type="text" name="no_nota" id="no_nota" class="form-control" placeholder="No Nota" required  maxlength="100" placeholder="No Nota" value="{{ $r->no_nota }}" readonly>
                  <span class="help-block" id="pesanNama"></span>
            </div>

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Pelanggan</label>
                  <input type="text" name="no_nota" id="no_nota" class="form-control" placeholder="No Nota" required  maxlength="100" placeholder="No Nota" value="{{ $r->nama }}" readonly>
                  <span class="help-block" id="pesanNama"></span>
            </div>

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Total</label>
                  <input type="text" name="total" id="total" class="form-control" placeholder="Total" required  maxlength="100" placeholder="Total" value="{{ uang($r->total) }}" readonly>
                  <span class="help-block" id="pesanNama"></span>
            </div>

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Berat (Gram)</label>
                  <input type="text" name="berat" id="berat" class="form-control" placeholder="Berat" required  maxlength="100" value="{{ uang($berat) }}" readonly>
                  <span class="help-block" id="pesanNama"></span>
            </div>

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Alamat Kirim</label>
                  <textarea name="alamat" id="alamat" class="form-control" placeholder="Alamat" required>{{ $r->alamat }}</textarea>
                  <span class="help-block" id="pesanNama"></span>
            </div>

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Ekspedisi [<a href="https://www.berdu.id/cek-ongkir" target="_blank">Cek Ongkir</a>]</label>
                  <textarea name="ekspedisi" id="ekspedisi" class="form-control" placeholder="Ekspedisi" required>{{ $r->ekspedisi }}</textarea>
                  <span class="help-block" id="pesanNama"></span>
            </div>

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> No Resi</label>
                  <textarea name="no_resi" id="no_resi" class="form-control" placeholder="No Resi" required>{{ $r->no_resi }}</textarea>
                  <span class="help-block" id="pesanNama"></span>
            </div>

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Status Kirim</label>
                  <textarea name="status_kirim" id="status_kirim" class="form-control" placeholder="Status Kirim" required>{{ $r->status_kirim }}</textarea>
                  <span class="help-block" id="pesanNama"></span>
            </div>

          <button class="btn btn-app" type="submit" id="submit">
          <i class="fa fa-save"></i> Update
          </button>

          <button class="btn btn-app" type="button" onClick="self.history.back()">
          <i class="fa fa-arrow-left"></i> Kembali
          </button>

          </form>
          @endforeach
        </div>
            <!-- /.box-body -->
          </div>
          </section>
@endsection
