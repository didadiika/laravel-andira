@extends('layouts.app')

{{-- Dipindahkan dari CI3: views/admin/produksi/penjahit.php --}}
@section('content')
<section class="content-header">
      <h1>
        Data Penjahit
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-cogs"></i> Kelola Produksi</a></li>
        <li class="active">Penjahit</li>
      </ol>
    </section>

    <section class="content">

<a class="btn btn-app" href="{{ base_url('produksi/penjahit/input') }}">
<i class="fa fa-plus"></i> Tambah Penjahit Baru
</a>

<div class="box">
  <!--Tombol Tambah Data-->
@if ($penjahit->isNotEmpty())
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
                  <th>Nama Penjahit</th>
                  <th>Alamat</th>
                  <th>Aksi</th>
                </tr>
                </thead>
                <tbody>

                  @php $no = 0; @endphp
                  @foreach ($penjahit as $s)
                    @php $no++; @endphp
                <tr>
                <td>{{ $no }}</td>
                <td>{{ $s->nama_penjahit }}</td>
                <td>{{ $s->alamat }}</td>
                <td>
                <a class="btn btn-default" href="{{ base_url('produksi/penjahit/edit/'.enkripsi_url($s->id_penjahit)) }}" title="Edit">
                <i class="fa fa-edit"></i>
                </a>
                <a class="btn btn-default" href="#" data-toggle="modal"
                data-target="#modal-danger{{ $s->id_penjahit }}" title="Hapus">
                <i class="fa fa-trash-o"></i>
                </a>
                <div class="modal modal-danger fade" id="modal-danger{{ $s->id_penjahit }}">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Konfirmasi</h4>
              </div>
              <div class="modal-body">
                <p>Hapus {{ $s->nama_penjahit }}?</p>
              </div>
              <div class="modal-footer">
                <a class="btn btn-outline pull-left" data-dismiss="modal">Tidak</a>
                <a class="btn btn-outline" href="{{ base_url('produksi/penjahit_hapus/'.enkripsi_url($s->id_penjahit)) }}">Ya</a>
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
