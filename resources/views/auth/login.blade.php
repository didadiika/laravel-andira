<!DOCTYPE html>
<html>
<head>
  @include('partials.auth-head')
  <title>Andira | Login</title>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="{{ route('login') }}"><b>ANDIRA</b> Fashion</a>
  </div>

  @if ($sisaHari <= 1 && $sisaHari >= 0)
    <div class="alert alert-danger alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
      <h4><i class="icon fa fa-ban"></i> Peringatan!</h4>
      Masa berlaku program anda tinggal <strong>{{ $sisaHari }} Hari</strong> lagi. Hubungi penyedia hosting anda dan perpanjang hosting sebelum hangus.
    </div>
  @elseif ($sisaHari < 0)
    <div class="alert alert-danger alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
      <h4><i class="icon fa fa-ban"></i> Peringatan!</h4>
      Masa berlaku hosting program anda sudah habis. Hubungi penyedia hosting anda.
    </div>
  @endif

  @include('partials.auth-form', ['kunci' => $sisaHari < 0])
</div>
</body>
</html>
