<!DOCTYPE html>
<html>
<head>
  @include('partials.auth-head')
  <title>Andira | Login Superadmin</title>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="{{ route('login.super') }}"><b>ANDIRA</b> Fashion</a>
  </div>

  @include('partials.auth-form', ['kunci' => false])
</div>
</body>
</html>
