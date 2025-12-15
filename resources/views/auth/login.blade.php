@extends('layouts.auth')

@section('form')

<!-- Content Wrapper. Contains page content -->
<div class="card-body">
  <p class="login-box-msg">Sign in to start your session</p>
  <form method="POST" action="{{ route('login') }}" enctype="multipart/form-data">
    @csrf
    <div class="input-group mb-3">
      <input id="username" type="text" class="form-control" placeholder="Username" name="username">
      <div class="input-group-append">
        <div class="input-group-text">
          <span class="fa fa-user"></span>
        </div>
      </div><div class="text-danger">@error('username'){{$username}}@enderror</div>
      {{-- @if ($errors->has('username'))
      <span class="help-block text-danger">{{ $errors->first('username')}}</span>
      @endif --}}
    </div>
    <div class="input-group mb-3">
      <input type="password" class="form-control" placeholder="Password" name="password">
      <div class="input-group-append">
        <div class="input-group-text">
          <span class="fa fa-lock"></span>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-8">
        <div class="icheck-primary">
          <input type="checkbox" id="remember">
          <label for="remember">
            Remember Me
          </label>
        </div>
      </div>

      <div class="col-4">
        <button type="submit" class="btn btn-primary btn-block">Sign In</button>
      </div>

    </div>
  </form>

  <p class="mb-1">
    <a href="{{ route('forgot_password') }}">I forgot my password</a>
  </p>
</div>
<!-- /.content-wrapper -->

@endsection