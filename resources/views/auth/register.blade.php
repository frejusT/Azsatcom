@extends('layouts.auth')

@section('form')

  <!-- Content Wrapper. Contains page content -->

  <div class="card-body register-card-body">
    <p class="login-box-msg">Register a new membership</p>
    <form method="POST" action="{{route('register')}}" enctype="multipart/form-data">
        @csrf 
        <div class="input-group mb-3">
            <input name="name" type="text" value="{{old('name')}}" class="form-control" placeholder="Full name">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fa fa-user"></span>
                </div>
            </div>
        </div>
        <div class="input-group mb-3">
            <input name="username" type="text" value="{{old('username')}}" class="form-control" placeholder="Username">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fa fa-user"></span>
                </div>
            </div>
        </div>
        <div class="input-group mb-3">
            <input name="email" type="email" value="{{old('email')}}" class="form-control" placeholder="Email">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fa fa-envelope"></span>
                </div>
            </div>
        </div>
        <div class="input-group mb-3">
            <input name="password" type="password" class="form-control" placeholder="Password">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fa fa-lock"></span>
                </div>
            </div>
        </div>
        <div class="input-group mb-3">
            <input name="password_confirmation" type="password" class="form-control" placeholder="Retype password">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="far fa-lock"></span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-8">
                <div class="icheck-primary">
                    <input type="checkbox" id="agreeTerms" name="terms" value="agree">
                    <label for="agreeTerms">
                        I agree to the <a href="#">terms</a>
                    </label>
                </div>
            </div>

            <div class="col-4">
                <button type="submit" class="btn btn-primary btn-block">Register</button>
            </div>

        </div>
    </form>
    {{-- <div class="social-auth-links text-center">
        <p>- OR -</p>
        <a href="#" class="btn btn-block btn-primary">
            <i class="fab fa-facebook mr-2"></i>
            Sign up using Facebook
        </a>
        <a href="#" class="btn btn-block btn-danger">
            <i class="fab fa-google-plus mr-2"></i>
            Sign up using Google+
        </a>
    </div> --}}
    <a href="/dashboard" class="text-center">Return Back</a>
</div>

  <!-- /.content-wrapper -->

@endsection