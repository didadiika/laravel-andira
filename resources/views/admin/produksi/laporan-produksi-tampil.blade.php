{{-- Dipindahkan dari CI3: views/admin/produksi/laporan-produksi-tampil.php --}}
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>LAPORAN PRODUKSI</title>
<link rel="stylesheet" href="{{ asset('assets/dist/css/print.css') }}" type="text/css" />

</head>
<style>
@media print {
input.noPrint { display: none; }
}
</style>
<body class="body">
<div id="wrapper">

  <h2 class="head">LAPORAN PRODUKSI</h2>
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
  <td>Jenis Kain</td>
  <td align="right">Harga Kain</td>
  <td align="right">Ongkos Produksi</td>
  <td align="right">Harga Jual</td>
  <td align="right">Laba</td>
  <td align="right">Jumlah Produksi</td>
  <td align="right">Jumlah Setor</td>
  <td align="right">Kurang Setor</td>

  </tr>
  </thead>
  <tbody>
  @foreach ($laporan as $l)
    @php
        $d = $laba[$l->id_produksi] ?? ['jumlah' => 0, 'ongkos' => 0, 'jual' => 0, 'laba' => 0];
        $setor = (int) ($jumlahSetor[$l->id_produksi] ?? 0);
    @endphp
  <tr>
    <td>{{ tgl_db($l->tanggal) }}</td>
    <td>{{ $l->jenis_kain }}</td>
    <td align="right">{{ uang($l->total_harga) }}</td>
    <td align="right">{{ uang($d['ongkos']) }}</td>
    <td align="right">{{ uang($d['jual']) }}</td>
    <td align="right">{{ uang($d['laba'] - $l->total_harga) }}</td>
    <td align="right">{{ uang($d['jumlah']) }}</td>
    <td align="right">{{ $setor }}</td>
    <td align="right">{{ uang($d['jumlah'] - $setor) }}</td>

  </tr>
  @php $t[] = $d['laba'] - $l->total_harga; @endphp
  @endforeach
  <tr>
  <td colspan="5">Jumlah Laba</td>
  <td align="right"><strong>{{ uang(array_sum($t)) }}</strong></td>
  <td colspan="3"></td>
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
