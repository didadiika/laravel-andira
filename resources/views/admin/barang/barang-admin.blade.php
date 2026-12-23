@extends('layouts.app')

{{-- Dipindahkan dari CI3: views/admin/barang/barang.php --}}
@section('content')
<script type="text/javascript">

$(document).ready(function(){
  var table = $('#tabel-barang').DataTable({
     "language": {
            "url": "{{ asset('assets/datatables/Indonesian.json') }}"
        },
        "processing": true,
        "serverSide": true,
        "order": [],
        "ajax": {
              url:"{{ base_url('barang/barang_tampil') }}",
              type:"POST",
        },
        "columnDefs": [ {
            "targets": 0,
            "orderable":false,
            "searchable":false
        },
        {
            "targets": 7,
            "orderable":false,
            "searchable":false
        }
        ],

    });

//GET HAPUS
$('#tabel-barang').on('click','.item_hapus',function(){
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
            url  : "{{ base_url('barang/barang_hapus') }}/"+id,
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
        Data Barang
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-cube"></i> Barang</a></li>
        <li class="active">Data Barang</li>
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
              <table id="tabel-barang" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th></th>
                  <th>No</th>
                  <th>Kode Barang</th>
                  <th>Nama Barang</th>
                  <th>Berat</th>
                  <th>Harga</th>
                  <th>Keterangan</th>
                  <th>Stok</th>
                  <th>Foto</th>
                </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                <tr>
                  <th></th>
                  <th>No</th>
                  <th>Kode Barang</th>
                  <th>Nama Barang</th>
                  <th>Berat</th>
                  <th>Harga</th>
                  <th>Keterangan</th>
                  <th>Stok</th>
                  <th>Foto</th>
                </tr>
                </tfoot>
              </table>
            </div>

            </div>

            <!-- /.box-body -->
          </div>
          </section>
@endsection
