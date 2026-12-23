@extends('layouts.app')

{{-- Dipindahkan dari CI3: views/admin/penjualan/penjualan-nota.php --}}
@section('content')
<script>

function copyToClipboard(element) {
  var $temp = $("<input>");
  $("body").append($temp);
  $temp.val($(element).text()).select();
  document.execCommand("copy");
  $temp.remove();
  alert("Order berhasil di copy !");
}

</script>
<section class="content-header">
      <h1>
        Nota Penjualan
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-shopping-cart"></i> Kelola Penjualan</a></li>
        <li class="active">Daftar Penjualan</li>
      </ol>
    </section>

<section class="content">

<div class="box">
  <!--Tombol Tambah Data-->
@foreach ($nota as $n)
  @if ($keranjang->isNotEmpty())
<div id="p1" class="hide">
Order Nota : <strong>#{{ $n->no_nota }}</strong> </br>
Tanggal : {{ tgl_db($n->tanggal) }} </br>
Pelanggan : {{ $n->nama }} </br>
Alamat : {{ $n->alamat }} </br>
Berat Gram : {{ uang($berat).' Gram' }} </br>
Grand Total : {{ uang($n->total) }} </br>
Ekspedisi : {{ $n->ekspedisi.' - '.$n->no_resi.' - '.$n->status_kirim }} </br>
</div>

            <div class="box-header">
              <h3 class="box-title">Daftar</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table width="50%">
    <tr>
    <td>No Nota :</td><td><strong>#{{ $n->no_nota }}</strong></td>
    </tr>
    <tr>
    <td>Tanggal :</td><td>{{ tgl_db($n->tanggal) }}</td>
    </tr>
    <tr>
    <tr>
    <td>Pelanggan :</td><td>{{ $n->nama.' - '.$n->nama_pelanggan }}</td>
    </tr>
  <tr>
    <td>Alamat :</td><td>{{ $n->alamat }}</td>
    </tr>
  <tr>
    <td>Berat Total (gram):</td><td>{{ uang($berat).' gram' }}</td>
    </tr>
  <tr>
    <td>Ekspedisi :</td><td>{{ $n->ekspedisi.' - '.$n->no_resi.' - '.$n->status_kirim }}</td>
    </tr>
    </table>
              <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Barang</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Sub Total</th>
                </tr>
                </thead>
                <tbody>

                  @php $no = 0; @endphp
                  @foreach ($keranjang as $k)
                    @php $no++; @endphp
                <tr>
    <td>{{ $k->nama_barang }}</td>
    <td align="right">{{ uang($k->harga) }}</td>
    <td align="right">{{ uang($k->jumlah) }}</td>
    <td align="right">{{ uang($k->harga * $k->jumlah) }}</td>
    </tr>
    @php $t[] = $k->harga * $k->jumlah; @endphp
    @endforeach
    <tr>
        <td colspan="3"><strong>Ongkir</strong></td>
        <td align="right"><strong>{{ uang($n->ongkir) }}</strong></td>
    </tr>
  <tr>
        <td colspan="3"><strong>Total</strong></td>
        <td align="right"><strong>{{ uang(array_sum($t)+ $n->ongkir) }}</strong></td>
    </tr>
                </tbody>
              </table>
            </div>
            </div>

            <br>
    <button class="btn btn-app" onclick="self.history.back()"><i class="fa fa-arrow-left"></i> Kembali</button>

  <a class="btn btn-app" href="#" data-toggle="modal"
                data-target="#modal-danger"><i class="fa fa-trash"></i> Hapus Transaksi</a>

  <div class="modal modal-danger fade" id="modal-danger">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Konfirmasi</h4>
              </div>
              <div class="modal-body">
                <p>Hapus Transaksi ini, Proses ini tidak bisa dibatalkan ?</p>
              </div>
              <div class="modal-footer">
                <a class="btn btn-outline pull-left" data-dismiss="modal">Tidak</a>
                <a class="btn btn-outline" href="{{ base_url('penjualan/penjualan_hapus_nota/'.$n->id_penjualan) }}">Ya</a>
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
        </div>
        <a class="btn btn-app" target="_blank" href="{{ base_url('penjualan/penjualan_cetak_nota/'.$idEnc) }}" ><i class="fa fa-print"></i> Cetak Nota</a>
        <a class="btn btn-app" href="#" onclick="copyToClipboard('#p1')"><i class="fa fa-copy"></i> Share ke Clipboard</a>
@else
  <div class='callout callout-danger'>
          Data tidak ditemukan.
        </div>
@endif
@endforeach
            <!-- /.box-body -->
          </div>
          </section>
@endsection
