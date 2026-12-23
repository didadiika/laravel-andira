{{-- Dipakai oleh auth/login dan auth/login-super. $kunci = true menonaktifkan form. --}}
@php $kunci = $kunci ?? false; @endphp
@if (session('message'))
  <div class="alert alert-danger alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <h4><i class="icon fa fa-ban"></i> Peringatan!</h4>
    {{ session('message') }}
  </div>
@endif
<div class="login-box-body">
  <p class="login-box-msg">Masukkan data akun anda</p>

  <form action="{{ route('login.aksi') }}" method="post">
    @csrf
    <div class="form-group has-feedback">
      <input type="text" name="username" id="username" class="form-control" placeholder="Username" value="{{ old('username') }}" required @disabled($kunci)>
      <span class="glyphicon glyphicon-user form-control-feedback"></span>
    </div>
    <div class="form-group has-feedback">
      <input type="password" name="password" id="password" class="form-control" placeholder="Password" required @disabled($kunci)>
      <span class="glyphicon glyphicon-lock form-control-feedback"></span>
    </div>
    <div class="pull-right">
      <div class="checkbox icheck" id="lihat-pass" style="cursor:pointer">
        <label><i id="eye" class="fa fa-eye-slash"></i> Lihat Password</label>
      </div>
    </div>
    <div class="row">
      <div class="col-xs-4">
        <button type="submit" class="btn btn-primary btn-block btn-flat" @disabled($kunci)>Login</button>
      </div>
    </div>
  </form>
</div>

<script src="{{ asset('assets/bower_components/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/plugins/iCheck/icheck.min.js') }}"></script>
<script>
  $(function () {
    $('#lihat-pass').click(function () {
      var tampil = $('#password').attr('type') === 'password';
      $('#password').prop('type', tampil ? 'text' : 'password');
      $('#eye').attr('class', tampil ? 'fa fa-eye' : 'fa fa-eye-slash');
    });
  });
</script>
