@extends('layouts.master')

@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  {{-- <livewire:client-show> --}}
    {{-- @livewire('store-client', ['clientInfo' => $clientInfo, 'slug' => $'slug']) --}}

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
            <li class="breadcrumb-item active">Validation</li>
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
              <h3 class="card-title">Quick Example <small>jQuery Validation</small></h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form id="quickForm" method="POST" action="{{ route('update-aboner-save', $clientInfo->slug) }}" enctype="multipart/form-data">
              @csrf
              <div class="card-body">

                <div class="form-group">
                  <label for="name">Last Name</label>
                  <input type="text" name="name" value="{{$clientInfo->name}}" class="form-control" id="name" autocomplete="off">
                  @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                  <small class="text-muted">Please enter a valide last name .</small>
                </div>
                <div class="form-group">
                  <label for="prenom">First Name</label>
                  <input type="text" name="prenom" value="{{$clientInfo->prenom}}" class="form-control" id="prenom" autocomplete="off">
                  @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                  <small class="text-muted">Please enter a valide first name .</small>
                </div>
                <div class="form-group">
                  <label for="mobile1">Telephone1</label>
                  <input type="text" name="mobile1" value="{{$clientInfo->mobile1}}"
                    class="form-control" id="mobile1" placeholder="eg:2332425260" autocomplete="off">
                  @error('mobile1') <span class="error">{{ $mobile1 }}</span> @enderror
                  <small class="text-muted">Please enter a valide Telephone .</small>
                </div>
                <div class="form-group">
                  <label for="mobile2">Telephone2</label>
                  <input type="text" name="mobile2" value="{{$clientInfo->mobile2}}"
                    class="form-control" id="mobile2" placeholder="eg:2332425260" autocomplete="off">
                  @error('mobile2') <span class="text-danger">{{ $message }}</span> @enderror
                  <small class="text-muted">Please enter a valide Number .</small>
                </div>
                <div class="form-group">
                  <label for="mobile3">Telephone3</label>
                  <input type="text" name="mobile3" value="{{$clientInfo->home1}}"
                    class="form-control" id="mobile3" placeholder="eg:2332425260" autocomplete="off">
                  @error('mobile3') <span class="text-danger">{{ $message }}</span> @enderror
                  <small class="text-muted">Please enter a valide Number .</small>
                </div>
                <div class="form-group">
                  <label for="address">Address</label>
                  <input type="text" name="address" value="{{$clientInfo->address}}" class="form-control" id="address"
                    placeholder="" autocomplete="off">
                  <small class="text-muted">Please enter a valide Address .</small>
                </div>
                <div class="form-group">
                  <label for="slug">Abonne Number</label>
                  <input type="text" name="slug" value="{{$clientInfo->slug}}" class="form-control"
                    id="slug" autocomplete="off">
                  @error('slug') <span class="text-danger">{{ $message }}</span> @enderror
                  <small class="text-muted">Please enter a valide Decoder Number .</small>
                </div>

                {{-- <div class="form-group">
                  <label for="category_package">Choose Package</label>
                  <select name="category_package" class="form-control select2bs4" style="width: 100%;">
                    <option value="" selected="selected">Choose...</option>
                    @foreach ($packages as $package)
                      <option value="{{ $package->sku_packages }}">{{$package->name}}</option>
                    @endforeach
                  </select>
                  <small class="text-muted">Please Select package name .</small>
                </div> --}}
                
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

@section('script')
<script>
  window.addEventListener('close-modal', event => {

    $('#modal-xl').modal('hide');
    $('#updateStudentModal').modal('hide');
    $('#deleteStudentModal').modal('hide');
  })
</script
@endsection