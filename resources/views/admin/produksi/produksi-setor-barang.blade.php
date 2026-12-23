@extends('layouts.app')

{{-- Dipindahkan dari CI3: views/admin/produksi/produksi-setor-barang.php --}}
@section('content')
<script type="text/javascript">

function uang(b)
  {
  var _minus = false;
  if (b<0) _minus = true;
  b = b.toString();
  b=b.replace(".","");
  b=b.replace("-","");
  c = "";
  panjang = b.length;
  j = 0;
  for (i = panjang; i > 0; i--){
     j = j + 1;
     if (((j % 3) == 1) && (j != 1)){
       c = b.substr(i-1,1) + "." + c;
     } else {
       c = b.substr(i-1,1) + c;
     }
  }
  if (_minus) c = "-" + c ;

  hasil = c;
  return hasil;
  }

function hitungTotal(){
    harga = $("#harga").val().toString().replace(/\./g,"");
        jumlah = $("#jumlah").val().toString().replace(/\./g,"");
        ongkos = $("#ongkos").val().toString().replace(/\./g,"");

    var laba = parseInt(jumlah) * (parseInt(harga) - parseInt(ongkos));
        $("#laba").val(uang(laba));

    }
</script>

@foreach ($nota as $n)
<section class="content-header">
    <h1>
        Produksi
    </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-cogs"></i> Kelola Produksi</a></li>
        <li class="active">Produksi</li>
      </ol>

    </section>

    <section class="content">

    <div class="box">
  <!--Tombol Tambah Data-->
@if ($nota->isNotEmpty())
            <div class="box-header">
              <h3 class="box-title">Detail Barang Jahitan</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                </thead>
                <tbody>

                  @php $no = 0; @endphp
                  @foreach ($nota as $s)
                    @php
                        $no++;
                        $foto = 'default.jpg';
                    @endphp
                    @if ($s->foto != '')
                      @php $foto = $s->foto; @endphp
                    @endif
                <tr>
                <td>Jenis Kain</td>
                <td>{{ $s->jenis_kain }}</td>
                <td align="right">Gambar Kain</td>
                </tr>
                <tr>
                <td>Nama Barang</td>
                <td>{{ $s->nama_barang }}</td>
                <td rowspan="3" align="right"> <img src="{{ base_url('upload/kain/'.$foto) }}" height="140" width="115"></td>

                </tr>
                <tr>
                <td>Nama Penjahit</td>
                <td>{{ $s->nama_penjahit }}</td>

                </tr>
                <tr>
                <td>Jumlah</td>
                <td>{{ uang($s->jumlah_produksi) }}</td>

                </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            </div>
@else
  <div class='callout callout-danger'>
          Data tidak ditemukan.
        </div>
@endif
            <!-- /.box-body -->
          </div>

  <!--Tombol Tambah Data-->
@if ($produksi_pem->isNotEmpty())
 <div class="box">
            <div class="box-header">
              <h3 class="box-title">Data Histori Setoran</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <div class="table-responsive">
              <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>No</th>
    <th>Tanggal</th>
    <th>Tanggungan Setor</th>
    <th>Jumlah Setor</th>
    <th>Sisa</th>
    <th>Catatan</th>
                  <th>Aksi</th>
                </tr>
                </thead>
                <tbody>

                  @php $no = 0; @endphp
                  @foreach ($produksi_pem as $p)
                    @php $no++; @endphp
                    @if ($no == 1)
                      @php $belum = $p->jumlah_produksi; @endphp
                    @else
                      @php $belum = $sisa; @endphp
                    @endif
                <tr>
                <td>{{ $no }}</td>
    <td>{{ tgl_db($p->tanggal) }}</td>
    <td>{{ $belum }}</td>
    <td>{{ uang($p->jumlah_setor) }}</td>
    <td>{{ uang($sisa = $belum - $p->jumlah_setor) }}</td>
    <td>{{ $p->catatan }}</td>
    <td>

  <span>
  <a href="#" data-toggle="modal"
                data-target="#modal-danger{{ $p->id_setor }}">Hapus</a>
  </span>
  <div class="modal modal-danger fade" id="modal-danger{{ $p->id_setor }}">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Konfirmasi</h4>
              </div>
              <div class="modal-body">
                <p>Hapus setoran {{ $p->nama_barang }} jumlah {{ $p->jumlah_setor }}?</p>
              </div>
              <div class="modal-footer">
                <a class="btn btn-outline pull-left" data-dismiss="modal">Tidak</a>
                <a class="btn btn-outline" href="{{ base_url('produksi/produksi_hapus_setoran/'.enkripsi_url($p->id_setor).'/'.enkripsi_url($p->id_d_produksi).'/'.enkripsi_url($p->id_produksi)) }}">Ya</a>
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
        </div>
  </td>

                </tr>
                  @endforeach

                </tbody>
              </table>
            </div>
            </div>
            <!-- /.box-body -->
          </div>
@endif

      <div class="box box-warning">

        <div class="box-header with-border">
          <h3 class="box-title">Form Tambah Setoran</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <form role="form" action="{{ base_url('produksi/produksi_simpan_tambah_setoran/'.$idDetailEnc.'/'.$idEnc) }}" method="post" autocomplete="off">
            @csrf

          <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Tanggal</label>
                  <input type="text" name="tanggal" id="tgl" class="form-control" maxlength="20" required="true" placeholder="Tanggal" data-date-format="dd-mm-yyyy" value="{{ date('d-m-Y') }}" onChange="showKode()">
                  <span class="help-block" id="pesanNama"></span>
            </div>

            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Jumlah Setor</label>
                  <input type="text" name="jumlah" id="jumlah" class="form-control" placeholder="Jumlah" required onkeydown="return numbersonly(this, event);" onkeyup="javascript:tandaPemisahTitik(this)">
                  <span class="help-block" id="pesanNama"></span>
            </div>
            <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Catatan</label>
                  <textarea name="catatan" id="catatan" class="form-control" placeholder="Catatan" required>-</textarea>
                  <span class="help-block" id="pesanNama"></span>
            </div>
          <button class="btn btn-app" type="submit" id="submit">
          <i class="fa fa-plus"></i> Tambah Data Setoran
          </button>

          <a class="btn btn-app"  href="{{ base_url('produksi/produksi/tambah-penjahit/'.$idEnc) }}">
          <i class="fa fa-arrow-left"></i> Kembali
          </a>

          </form>
        </div>
        <!-- /.box-body -->

</div>
    </section>
@endforeach
@endsection
