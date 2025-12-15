@extends('layouts.master')
{{-- <link rel="stylesheet" href="{{ asset('assets/datatable/css/dataTables.bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/datatable/css/dataTables.bootstrap4.min.css') }}"> --}}
    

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
            <li class="breadcrumb-item active">Sales List</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title"></h3>
    
              <div class="card-tools">
                <div class="input-group input-group-sm" style="width: 150px;">
                  <input type="text" name="table_search" class="form-control float-right" placeholder="Search">
    
                  <div class="input-group-append">
                    <button type="submit" class="btn btn-default">
                      <i class="fas fa-search"></i>
                    </button>
                  </div>
                </div>
              </div>
              <div class="float-left">
                <select class="form-control selectric">
                  <option>Bulk Action</option>
                  <option class="smsBulk">Send SmS</option>
                  {{-- <option>Publier</option>
                  <option>Supprimer</option> --}}
                </select>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0" style="height: 600px;">
              <table class="table table-head-fixed text-nowrap">
                <thead>
                  <tr>
                    <th class="text-center">
                      {{-- {{__('x')}} --}}
                      <div class="custom-checkbox custom-checkbox-table custom-control">
                        <input name="main_checkbox" type="checkbox" class="custom-control-input" id="checkbox-all">
                        <label for="checkbox-all" class="custom-control-label">&nbsp;</label>
                      </div>
                    </th>
                    <th>Client Name</th>
                    <th>Date Subscribed</th>
                    <th>Subscribed To</th>
                    <th>Date End</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($packageRenewals as $packageRenewal )
                  <tr class="table-all">
                    {{-- <form id="sendBulk" action="{{route('sms',  $packageRenewal->slug)}}" method="GET"
                      style="display: none;"> --}}
                    <td class="text-center">
                      <div class="custom-checkbox custom-control">
                        <input value="{{$packageRenewal->slug}}" type="checkbox" name="sale_checkbox[]" data-checkboxes="mygroup" class="custom-control-input phones"
                          id="checkbox-{{$packageRenewal->slug}}">
                        <label for="checkbox-{{$packageRenewal->slug}}" class="custom-control-label">&nbsp;</label>
                      </div>
                    </td>
                  {{-- </form> --}}
                    <td>{{App\Models\Client::where('id', $packageRenewal->client_id)->first()->name}}</td>
                    <td>{{$packageRenewal->created_at}}</td>
                    <td>{{App\Models\CategoryPackage::where('id', $packageRenewal->category_package_id)->first()->name}}</td>
                    <td>{{$packageRenewal->subscription_ends_on}}</td>
                    <td>
                      {{-- Definitel Looking for two more condition --}}
                      @if ($packageRenewal->alert_start_on > Carbon\Carbon::now()->toDateTimeString())
                      <span class="badge bg-success">OnGoing</span>                        
                      @elseif (($packageRenewal->alert_start_on <= Carbon\Carbon::now()->toDateTimeString()) && ($packageRenewal->subscription_ends_on > (Carbon\Carbon::now())->toDateTimeString()))
                      <span class="badge bg-warning">Pending</span>                        
                      @elseif (($packageRenewal->subscription_ends_on <= (Carbon\Carbon::now()->add(7, 'hours'))->toDateTimeString())&&($packageRenewal->alert_start_on <= Carbon\Carbon::now()->toDateTimeString()))
                      <span class="badge bg-danger">Expired</span>
                      @endif
                    </td>
                    <td><button class="btn btn-default"><i class="fa fa-envelope-dot"><a href="{{route('sms',  $packageRenewal->slug)}}">SmS</a></i></button></td>
                  <tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->

            <div class="card-footer text-right">
              <nav class="d-inline-block">
                <ul class="pagination mb-0">
                {!!$packageRenewals->links()!!}
                </ul>
              </nav>
            </div>

          </div>
          <!-- /.card -->
        </div>
      </div>
      <!-- /.row -->

    </div>
  </section>
  
</div>
<!-- /.content-wrapper -->

@endsection

@section('scripts')
{{-- <script type="text/javascript">

</script> --}}

{{-- <script src="{{ asset('assets/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/datatable/js/dataTables.bootstrap4.min.js') }}"></script> --}}

<script type="text/javascript">

$(function() {

    // $(document).ready(function () {

    //       /* When click */
    //   $('select').on('change', function (e) {
    //     // checkUncheck(checkBox);
    //     e.preventDefault();
    //     // console.log('notificationId');
    //     $.ajaxSetup({
    //       headers: {
    //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //       }
    //     });

    //     var notificationId[] = $(this).closest('.table-all').find('.phones').val();
    //         // console.log(notificationId);

    //     $.ajax({
    //       method: "GET",
    //       url: "/sms/{slug}",
    //       data: {
    //         'prod_id': notificationId,
    //       },
    //       success: function(response){
    //       }
    //     });
    //   });
    // });

    $(document).on('click','input[name="main_checkbox"]', function(){
      if(this.checked){
        // console.log(this.checked);
        $('input[name="sale_checkbox[]"]').each(function(){
            this.checked = true;
        });
      }else{
        $('input[name="sale_checkbox[]"]').each(function(){
            this.checked = false;
        });
      }
    });

    $(document).ready(function () {
      function phoneToPass(){
        var checkedCountries = [];
          $('input[name="sale_checkbox[]"]:checked').each(function(){
              checkedCountries.push(JSON.parse(JSON.stringify($(this).closest('.table-all').find('.phones').val())));
          });
          if(checkedCountries.length >=3){
            let url = "{{ route('sms', ':slug') }}";
            url = url.replace(':slug', checkedCountries);
            document.location.href=url;
          }
      }    
      $(".selectric").on("change", phoneToPass);
    });
    
  });
</script>
@endsection