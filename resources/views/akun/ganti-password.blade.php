@extends('layouts.app')

@section('title', 'Ganti Password')

@section('content')
<section class="content-header">
  <h1>Ganti Password</h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-user"></i> Akun</a></li>
    <li class="active">Ganti Password</li>
  </ol>
</section>

<section class="content">
  <div class="box box-warning">
    <div class="box-header with-border">
      <h3 class="box-title">Masukkan Data</h3>
    </div>
    <div class="box-body">
      @if (session('pesan_error'))
        <div class="callout callout-danger">{{ session('pesan_error') }}</div>
      @endif
      @if (session('pesan_sukses'))
        <div class="callout callout-info">{{ session('pesan_sukses') }}</div>
      @endif
      @if ($errors->any())
        <div class="callout callout-danger">{{ $errors->first() }}</div>
      @endif

      <form role="form" action="{{ url('akun/ganti_password_update') }}" method="post" autocomplete="off">
        @csrf
        <div class="form-group">
          <label class="control-label">Password Sekarang</label>
          <input type="password" name="pass1" class="form-control" maxlength="32" placeholder="Password Sekarang" required>
        </div>
        <div class="form-group">
          <label class="control-label">Password Baru</label>
          <input type="password" name="pass2" class="form-control" maxlength="32" placeholder="Password Baru" required>
        </div>
        <div class="form-group">
          <label class="control-label">Masukkan Lagi Password Baru</label>
          <input type="password" name="pass3" class="form-control" maxlength="32" placeholder="Password Baru" required>
        </div>

        <button class="btn btn-app" type="submit"><i class="fa fa-save"></i> Simpan</button>
        <button class="btn btn-app" type="button" onclick="self.history.back()"><i class="fa fa-arrow-left"></i> Kembali</button>
      </form>
    </div>
  </div>
</section>
@endsection
