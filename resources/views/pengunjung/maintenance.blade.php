<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Andira Fashion</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bower_components/font-awesome/css/font-awesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bower_components/Ionicons/css/ionicons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/dist/css/AdminLTE.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/dist/css/source-sans-pro.css') }}">
</head>
<body class="hold-transition lockscreen">
<div class="lockscreen-wrapper">
  <div class="lockscreen-logo">
    <a href="{{ route('login') }}"><b>ANDIRA</b> Fashion</a>
  </div>
  <div class="lockscreen-name">Dika</div>

  <div class="lockscreen-item">
    <div class="lockscreen-image">
      <img src="{{ asset('assets/foto/developer.jpg') }}" alt="User Image">
    </div>
    <form class="lockscreen-credentials">
      <div class="input-group">
        <input type="text" class="form-control" readonly value="Maaf, sedang ada perawatan rutin">
        <div class="input-group-btn">
          <button type="button" class="btn"><i class="fa fa-arrow-right text-muted"></i></button>
        </div>
      </div>
    </form>
  </div>
  <div class="help-block text-center">
    Sistem sedang dilakukan Perawatan Rutin.
  </div>
  <div class="lockscreen-footer text-center">
    Copyright &copy; {{ date('Y') }} <b><a href="https://pausmenari.com" class="text-black">Madani Developer</a></b><br>
    All rights reserved
  </div>
</div>
<script src="{{ asset('assets/bower_components/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
</body>
</html>
