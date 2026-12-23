{{-- Dipindahkan dari CI3: views/admin/barang/laporan-stok-tampil.php --}}
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>LAPORAN STOK</title>
<link rel="stylesheet" href="{{ asset('assets/dist/css/print.css') }}" type="text/css" />

</head>
<style>
@media print {
input.noPrint { display: none; }
}
</style>
<body class="body">
<div id="wrapper">

  <h2 class="head">LAPORAN STOK</h2>
  <table class="tabel" id="myTable">
  <thead>
  <tr>
  <td width="50%">Per Tanggal :</td>
  <td align="right">{{ tgl_indo($judul['sampai']) }}</td>
  </tr>
  </thead>
  </table>
  @if ($laporan->isNotEmpty())
  <table class="tabel" id="myTable">
  <thead>
  <tr>
  <td>Barang</td>
  <td>Keterangan</td>
  <td align="right">Jumlah Masuk</td>
  <td align="right">Jumlah Keluar</td>

  <td align="right">Sisa</td>

  </tr>
  </thead>
  <tbody>
  @foreach ($laporan as $l)
    @php
        $masuk = $masukBrg[$l->id_brg] ?? null;
        $keluar = $keluarBrg[$l->id_brg] ?? null;
        $sisa = $masuk - $keluar;
    @endphp
  <tr>
    <td>{{ $l->nama_barang }}</td>
    <td>{{ $l->keterangan }}</td>
    <td align="right">{{ $masuk }}</td>
    <td align="right">{{ $keluar }}</td>
    <td align="right">{{ $sisa }}</td>
  </tr>
  @php
      $m[] = $masuk;
      $k[] = $keluar;
      $s[] = $sisa;
  @endphp
  @endforeach
  <tr>
  <td colspan="2"><strong>Total (Sampai {{ tgl_indo($judul['sampai']) }})</strong></td>
  <td align="right"><strong>{{ uang(array_sum($m)) }}</strong></td>
  <td align="right"><strong>{{ uang(array_sum($k)) }}</strong></td>
  <td align="right"><strong>{{ uang(array_sum($s)) }}</strong></td>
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
