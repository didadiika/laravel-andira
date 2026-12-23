{{-- Dipindahkan dari CI3: views/admin/penjualan/penjualan-invoice.php --}}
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

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>INVOICE</title>
<link rel="stylesheet" href="{{ asset('assets/dist/css/print.css') }}" type="text/css" />

</head>
<style>
@media print {
input.noPrint { display: none; }
}
</style>
<body class="body">
<div id="wrapper">
<table width="100%">
  <tr>
    <td width="80%"><h2 class="head">INVOICE</h2></td>
    <td width="20%"><img src="{{ base_url('assets/foto/logo-kecil-asli.png') }}"></td>
  </tr>
  </table>

  <!--Tombol Tambah Data-->
@foreach ($nota as $n)
  @if ($keranjang->isNotEmpty())

    <table class='tabel'>
    <tr>
    <td>No Nota</td><td>:</td><td><strong>#{{ $n->no_nota }}</strong></td>
    <td rowspan="4" width="27%"><strong>
    @if ($n->status === 'Selesai')
    <span style='font-size:24px;'>LUNAS</span>
    @elseif (!empty($n->jatuh_tempo))
    Tempo {{ round((strtotime($n->jatuh_tempo) - strtotime($n->tanggal)) / (24*60*60)).' Hari' }}
    </br>Batas Pembayaran ({{ tgl_db($n->jatuh_tempo) }})  @else <span style='font-size:24px;'>BELUM LUNAS</span> @endif </strong></td>
    </tr>
    <tr>
    <td>Nota</td><td>:</td><td><strong>{{ $n->jenis }}</strong></td>
    </tr>
    <tr>
    <td>Tanggal</td><td>:</td><td>{{ tgl_db($n->tanggal) }}</td>
    </tr>
    <tr>
    <td>Pengirim</td><td>:</td><td>Andira Fashion / Arfa Casual</td>
    </tr>
    </table>

    <table class='tabel'>
    <tr><td><strong>{{ ucwords(strtolower($n->nama.' - '.$n->nama_pelanggan)) }}</strong></td><td colspan="2"><strong>{{ ucwords(strtolower($n->alamat)) }}
    </br>
    {{ $n->no_hp }}
    </strong></td>
    </tr>
    <tr>
    <td>Ekspedisi</td><td width="3%">:</td><td>{{ $n->ekspedisi.' - '.$n->no_resi.' - '.$n->status_kirim }}</td>
    </tr>
  <tr>
    <td>Berat Total (gram)</td><td>:</td><td>{{ uang($berat).' gram' }}</td>
    </tr>
    <tr>
    <td>Total Item</td><td>:</td><td>{{ $keranjang->count() }}</td>
    </tr>
    <tr>
    <td>Total Qty</td><td>:</td><td>{{ $qty }}</td>
    </tr>
    <tr>
    <td>Catatan</td><td>:</td><td></td>
    </tr>

    </table>

              <table class="tabel">
                <thead>
                <tr>
            <td><strong>Barang</strong></td>
            <td><strong>Harga</strong></td>
            <td><strong>Jumlah</strong></td>
            <td><strong>Sub Total</strong></td>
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
    @php
        $t[] = $k->harga * $k->jumlah;
        $j[] = $k->jumlah;
    @endphp
    @endforeach
    <tr>
        <td colspan="3"><strong>Ongkir</strong></td>
        <td align="right"><strong>{{ uang($n->ongkir) }}</strong></td>
    </tr>
    <tr>
        <td colspan="3"><strong>Total</strong></td>
        <td align="right"><strong>{{ uang(array_sum($t) + $n->ongkir) }}</strong></td>
    </tr>
                </tbody>
              </table>

            <br>
            @if ($bayar->isNotEmpty())
            <h4>Riwayat Pembayaran</h4>
            <table class="tabel">
            <thead>
            <tr>
            <td>Tanggal</td>
            <td>Metode Bayar</td>
            <td>Nominal</td>
            <td>Kurang Bayar</td>
            </tr>
            </thead>

            <tbody>
                @php $sisa = array_sum($t) + $n->ongkir; @endphp
                @foreach ($bayar as $r)
                <tr>
                    <td>{{ tgl_db($r->tanggal) }}</td>
                    <td>{{ $r->metode_bayar }}</td>
                    <td>{{ uang($r->nominal) }}</td>
                    <td>{{ uang($sisa = $sisa - $r->nominal) }}</td>
                </tr>
                @endforeach
            </tbody>
            </table>
            @endif

            @if ($rek->isNotEmpty())
            <table class="tabel">
            @foreach ($rek as $r)
            <tr>
            <td align="center"><img src="{{ base_url($r->link_logo) }}" height="40" width="120"></td>
            <td><strong>{{ $r->no_rekening }}</strong></td>
            <td><strong>{{ $r->nama_rekening }}</strong></td>
            </tr>
            @endforeach
            </table>
            @endif
<br>
<br>
    <button class="btn btn-app" onclick="print()"><i class="fa fa-arrow-left"></i> Cetak</button>
    <button class="btn btn-app" onclick="self.history.back()"><i class="fa fa-arrow-left"></i> Kembali</button>

@else
  <div class='callout callout-danger'>
          Data tidak ditemukan.
        </div>
@endif
@endforeach

          </body>
</html>
