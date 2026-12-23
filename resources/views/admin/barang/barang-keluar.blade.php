@extends('layouts.app')

{{-- Dipindahkan dari CI3: views/admin/barang/barang-keluar.php --}}
@section('content')
<script type="text/javascript">

$(document).ready(function(){
  var table = $('#tabel-barang-keluar').DataTable({
     "language": {
            "url": "{{ asset('assets/datatables/Indonesian.json') }}"
        },
        "processing": true,
        "serverSide": true,
        "order": [],
        "ajax": {
              url:"{{ base_url('barang/barang_keluar_tampil') }}",
              type:"POST",
        }

    });

//GET HAPUS
$('#tabel-barang-keluar').on('click','.item_hapus',function(){
            var id=$(this).attr('data');
            var nama=$(this).attr('nama-barang');
            $('#ModalHapus').modal('show');
            $('[name="id_hapus"]').val(id);
            $('#nama_barang').text(nama);
        });

        //Hapus Barang
        $('#btn_hapus').on('click',function(){
          $('#btn_hapus').prop("disabled",true);
            var id=$('#id_hapus').val();
            $.ajax({
            type : "POST",
            url  : "{{ base_url('barang/barang_keluar_hapus') }}/"+id,
            data : {id: id},
                    success: function(data){
                            $('#ModalHapus').modal('hide');
                            table.ajax.reload();
                            $('#btn_hapus').prop("disabled",false);
                    }
                });
                return false;
            });
});
</script>
<section class="content-header">
      <h1>
        Barang Keluar
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-cube"></i> Barang</a></li>
        <li class="active">Barang Keluar</li>
      </ol>
    </section>

    <section class="content">

<div class="box">
  <!--Tombol Tambah Data-->

            <div class="box-header">
              <h3 class="box-title">Daftar</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <div class="table-responsive">
              <table id="tabel-barang-keluar" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>No</th>
                  <th>Tanggal</th>
                  <th>Kode - Nama Barang</th>
                  <th>Jumlah Keluar</th>
                  <th>Hapus</th>
                </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                <tr>
                  <th>No</th>
                  <th>Tanggal</th>
                  <th>Kode - Nama Barang</th>
                  <th>Jumlah Keluar</th>
                  <th>Hapus</th>
                </tr>
                </tfoot>
              </table>
            </div>
             <!--MODAL HAPUS-->
        <div class="modal fade" id="ModalHapus" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
                        <h4 class="modal-title" id="myModalLabel">Hapus Barang Keluar</h4>
                    </div>
                    <form class="form-horizontal">
                    <div class="modal-body">

                            <input type="hidden" name="id_hapus" id="id_hapus" value="">
                            <div class="alert alert-warning"><p>Apakah Anda yakin mau menghapus <span id="nama_barang"></span> ini?</p></div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                        <button class="btn_hapus btn btn-danger" id="btn_hapus">Hapus</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <!--END MODAL HAPUS-->
            </div>

            <!-- /.box-body -->
          </div>
          </section>
@endsection
