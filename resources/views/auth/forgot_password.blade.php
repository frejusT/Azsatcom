@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('form')
<div class="card-body">
    <p class="login-box-msg">Forgot Password</p>
    <form method="POST" action="" enctype="multipart/form-data">
      @csrf
      <div class="input-group mb-3">
        <input id="username" type="text" class="form-control" placeholder="Username" name="username">
        <div class="input-group-append">
          <div class="input-group-text">
            <span class="fa fa-envelope"></span>
          </div>
        </div><div class="text-danger">@error('username'){{$username}}@enderror</div>
      </div>
          <button type="submit" class="btn btn-primary btn-block">Send Password Reset Link</button>  
      </div>
    </form>
  
    
  </div>
  <!-- /.content-wrapper -->
@endsection
