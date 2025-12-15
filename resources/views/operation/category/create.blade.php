@extends('layouts.master')

@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Welcome Back <i>{{Auth::user()->name}}</i></h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
            <li class="breadcrumb-item active">Package</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- jquery validation -->
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Quick Package <small>Creation</small></h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form id="quickForm" method="POST" action="{{ route('store.category') }}" enctype="multipart/form-data">
              @csrf
              <div class="card-body">
                <div class="form-group">
                  <label for="brand">Choose Antennas</label>
                  <select name="brand" class="form-control select2bs4" style="width: 100%;">
                    <option value="" selected="selected">Choose...</option>
                    @foreach ($brands as $brand)
                      <option value="{{ $brand->sku_antennas }}">{{$brand->name}}</option>
                    @endforeach
                  </select>
                  <small class="text-muted">Please Select antenna name .</small>
                </div>

                <div class="form-group">
                  <label for="name">Name Package</label>
                  <input type="text" name="name" value="{{old('name')}}" class="form-control" id="name" placeholder="Family/Regular..." required>
                  <small class="text-muted">Please enter a valide Package name .</small>
                </div>

                <div class="form-group">
                  <label for="price">Price Package</label>
                  <input type="number" name="price" value="{{old('price')}}" class="form-control" id="price" required>
                  <small class="text-muted">Please enter a valide amount .</small>
                </div>

                <div class="form-group">
                  <label for="price">Amout Day Valide</label>
                  <input type="number" name="valideDays" value="{{old('valideDays')}}" class="form-control" id="valideDays" required>
                  <small class="text-muted">Please enter a valide amount .</small>
                </div>

                <div class="form-group mb-0">
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="terms" class="custom-control-input" id="exampleCheck1">
                    <label class="custom-control-label" for="exampleCheck1">Save this information <a href="">for next time</a>.</label>
                  </div>
                </div>
              </div>
              <hr class="mb-4">
              <!-- /.card-body -->
              <div class="card-footer">
                <button type="submit" class="btn btn-primary">Continue to save</button>
              </div>
            </form>
          </div>
          <!-- /.card -->
          </div>
        <!--/.col (left) -->
        <!-- right column -->
        <div class="col-md-6">

        </div>
        <!--/.col (right) -->
      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->


@endsection