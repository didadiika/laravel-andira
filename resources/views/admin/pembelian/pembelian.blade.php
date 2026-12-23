@extends('layouts.app')

{{-- Dipindahkan dari CI3: views/admin/pembelian/pembelian.php --}}
@section('content')
<section class="content-header">
      <h1>
        Transaksi Pembelian
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-arrow-down"></i> Kelola Pembelian</a></li>
        <li class="active">Transaksi Pembelian</li>
      </ol>
    </section>

    <section class="content">

<a class="btn btn-app" href="{{ base_url('pembelian/pembelian/input') }}">
<i class="fa fa-plus"></i> Pembelian Baru
</a>

<div class="box">
  <!--Tombol Tambah Data-->
@if ($pembelian->isNotEmpty())
            <div class="box-header">
              <h3 class="box-title">Daftar</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <div class="table-responsive">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>No</th>
                  <th>Tanggal</th>
                  <th>Toko</th>
                  <th>Jenis Pembelian</th>
                  <th>Total</th>
                  <th>Aksi</th>
                </tr>
                </thead>
                <tbody>

                  @php $no = 0; @endphp
                  @foreach ($pembelian as $s)
                    @php $no++; @endphp
                <tr>
                <td>{{ $no }}</td>
                <td>{{ tgl_db($s->tanggal) }}</td>
                <td>{{ $s->nama_toko }}</td>
                <td>{{ $s->jenis_pembelian }}</td>
                <td>{{ uang($s->total) }}</td>
                <td>
                <a class="btn btn-default" href="{{ base_url('pembelian/pembelian/edit/'.enkripsi_url($s->id_beli)) }}" title="Edit">
                <i class="fa fa-edit"></i>
                </a>
                <a class="btn btn-default" href="#" data-toggle="modal"
                data-target="#modal-danger{{ $s->id_beli }}" title="Hapus">
                <i class="fa fa-trash-o"></i>
                </a>
                <div class="modal modal-danger fade" id="modal-danger{{ $s->id_beli }}">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Konfirmasi</h4>
              </div>
              <div class="modal-body">
                <p>Hapus Transaksi Pembelian <strong>Toko : {{ $s->nama_toko }}, Tanggal : {{ tgl_db($s->tanggal) }} </strong> ?</p>
              </div>
              <div class="modal-footer">
                <a class="btn btn-outline pull-left" data-dismiss="modal">Tidak</a>
                <a class="btn btn-outline" href="{{ base_url('pembelian/pembelian_hapus/'.enkripsi_url($s->id_beli)) }}">Ya</a>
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
@else
  <div class='callout callout-danger'>
          Data tidak ditemukan.
        </div>
@endif
            <!-- /.box-body -->
          </div>
          </section>
@endsection
