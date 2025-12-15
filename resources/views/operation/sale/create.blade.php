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
            <form id="quickForm" method="POST" action="{{ route('store.sale') }}" enctype="multipart/form-data">
              @csrf
              <div class="card-body">

                <div class="form-group">
                  <label for="name">Reveived From</label>
                  <input type="text" name="name" value="{{$clientInfo->name.' '.$clientInfo->prenom}}" class="form-control" id="name" readonly>
                  {{-- <small class="text-muted">Please enter a valide Package name .</small> --}}
                </div>

                <div class="form-group">
                  <label for="decoder_number">Client Decoder Number</label>
                  <input type="text" name="decoder_number" value="{{$clientInfo->slug}}" class="form-control" id="decoder_number" readonly>
                  {{-- <small class="text-muted">Please enter a valide Package name .</small> --}}
                </div>

                <div class="form-group">
                  <label for="decoder_number">Phone Number</label>
                  <input type="text" name="mobile1" value="{{$clientInfo->mobile1}}" class="form-control" id="decoder_number" readonly>
                  {{-- <small class="text-muted">Please enter a valide Package name .</small> --}}
                </div>

                {{-- <div class="form-group">
                  <label for="sum_of">Sum Of</label>
                  <input type="number" name="sum_of" value="{{old('sum_of')}}" class="form-control" id="sum_of" autocomplete="off" required> --}}
                  {{-- <small class="text-muted">Please enter a valide Package name .</small> --}}
                {{-- </div> --}}

                <div class="form-group">
                  <label for="category_package">Choose Package</label>
                  <select name="category_package" class="form-control select2bs4" style="width: 100%;">
                    <option value="" selected="selected">Choose...</option>
                    @foreach ($packages as $package)
                      <option value="{{ $package->sku_packages }}">{{$package->name}}</option>
                    @endforeach
                  </select>
                  <small class="text-muted">Please Select package name .</small>
                </div>

                <div class="form-group">
                  <label for="name">Seller Account</label>
                  <input type="text" name="account" value="{{old('account')}}" class="form-control" id="account" placeholder="Paul/George..." autocomplete="off">
                  <small class="text-muted">Please enter a valide Account name .</small>
                </div>

                @if (is_null($salesInfo))
                <div class="form-group">
                  <label for="price">Last Subscribe Ends</label>
                  <input type="text" name="last_subscribed" value="{{__('Fresh Client')}}" class="form-control" id="last_subscribed" readonly>
                </div>
                @else
                <div class="form-group">
                  <label for="price">Last Subscribe Ends</label>
                  <input type="text" name="last_subscribed" value="{{Carbon\Carbon::parse($salesInfo->created_at)->format('d/m/Y').' End On '.Carbon\Carbon::parse($salesInfo->subscription_ends_on)->format('d/m/Y')}}" class="form-control" id="last_subscribed" readonly>
                </div>
                @endif

                <div class="form-group">
                  <label for="description">Description</label>
                  <textarea type="text" name="description" value="{{old('description')}}" class="form-control" id="description" rows="4" autocomplete="off"></textarea>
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

@section('script')
<script>
  window.addEventListener('close-modal', event => {

    $('#modal-xl').modal('hide');
    $('#updateStudentModal').modal('hide');
    $('#deleteStudentModal').modal('hide');
  })
</script
@endsection