{{-- Dipindahkan dari CI3: views/admin/penjualan/laporan-penjualan-tampil.php --}}
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>LAPORAN PENJUALAN</title>
<link rel="stylesheet" href="{{ asset('assets/dist/css/print.css') }}" type="text/css" />

</head>
<style>
@media print {
input.noPrint { display: none; }
}
</style>
<body class="body">
<div id="wrapper">

  <h2 class="head">LAPORAN PENJUALAN</h2>
  <table class="tabel" id="myTable">
  <thead>
  <tr>
  <td width="50%">Periode :</td>
  <td align="right">{{ tgl_indo($judul['dari']).' - '.tgl_indo($judul['sampai']) }}</td>
  </tr>
  </thead>
  </table>
  @if ($laporan->isNotEmpty())
  <table class="tabel" id="myTable">
  <thead>
  <tr>
  <td>Tanggal</td>
  <td>Pelanggan</td>
  <td>Kota</td>
  <td>Alamat</td>
  <td>Ekspedisi</td>
  <td>Status Kirim</td>
  <td align="right">Total</td>

  </tr>
  </thead>
  <tbody>
  @foreach ($laporan as $l)
  <tr>
    <td>{{ tgl_db($l->tanggal) }}</td>
    <td>{{ $l->nama }}</td>
    <td>{{ $l->kota }}</td>
    <td>{{ $l->alamat }}</td>
    <td><strong>{{ $l->ekspedisi.' - '.$l->no_resi }}</strong></td>
    <td><strong>{{ $l->status_kirim }}</strong></td>
    <td align="right">{{ uang($l->total) }}</td>

  </tr>
  @php $t[] = $l->total; @endphp
  @endforeach
  <tr>
  <td colspan="6"><strong>Total ({{ tgl_indo($judul['dari']).' - '.tgl_indo($judul['sampai']) }})</strong></td>
  <td align="right"><strong>{{ uang(array_sum($t)) }}</strong></td>
  </tr>
  </tbody>
</table>
@else
  <div align='center'><strong><h3>Transaksi Tidak ditemukan !</h3></strong></div>
@endif

<br>
<div align="center">
<button type="button" onclick="window.print()">Cetak Halaman</button>
</div>

</div>
</body>
</html>
