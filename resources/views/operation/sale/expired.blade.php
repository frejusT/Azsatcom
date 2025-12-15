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
            <li class="breadcrumb-item active">Subscribed List</li>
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
                <form method="GET" action="{{ route('expires') }}">
                  <div class="input-group input-group-sm" style="width: 350px;">
                    <input type="date" name="start_date" class="form-control float-right" placeholder="Search" value="{{ request('start_date') }}">
                    <input type="date" name="end_date" class="form-control float-right" placeholder="Search" value="{{ request('end_date') }}">
      
                    <div class="input-group-append">
                      <button type="submit" class="btn btn-default">
                        <i class="fas fa-search"></i>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
              <div class="float-left">
                <button class="btn btn-default bulk-button" id="bulk-social"><i class="fa fa-envelope-dot"><a href="javascript:void()">{{__('Social Broadcasting')}}</a></i></button>
                <button class="btn btn-default bulk-button" id="bulk-sms"><i class="fa fa-envelope-dot"><a href="javascript:void()">{{__('SmS Broadcasting')}}</a></i></button>
                {{-- <select class="form-control selectric">
                  <option>Bulk Action</option>
                  <option class="smsBulk">Send SmS</option>
                </select> --}}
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

                  @if (isset($packageRenewals) && count($packageRenewals) > 0)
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
                        <td>{{App\Models\Client::where('id', $packageRenewal->client_id)->first()->name.' '.App\Models\Client::where('id', $packageRenewal->client_id)->first()->prenom}}</td>
                        <td>{{$packageRenewal->created_at}}</td>
                        <td>{{App\Models\CategoryPackage::where('id', $packageRenewal->category_package_id)->first()->name}}</td>
                        <td>{{date('Y-m-d', strtotime($packageRenewal->subscription_ends_on))}}</td>
                        <td>
                          @php
                            $resultDifference = Carbon\Carbon::parse(($packageRenewal->subscription_ends_on))->diffInDays($packageRenewal->created_at);
                            // dd($resultDifference)
                          @endphp
                          {{-- Definitel Looking for two more condition --}}
                          {{-- @if ($packageRenewal->alert_start_on > Carbon\Carbon::now()->toDateTimeString()) --}}
                          <span class="badge bg-danger">Expired</span>                        
                          {{-- @elseif (($packageRenewal->alert_start_on <= Carbon\Carbon::now()->toDateTimeString()) && ($packageRenewal->subscription_ends_on > (Carbon\Carbon::now())->toDateTimeString()))
                          <span class="badge bg-warning">Pending</span>                        
                          @elseif (($packageRenewal->subscription_ends_on <= (Carbon\Carbon::now()->add(7, 'hours'))->toDateTimeString())&&($packageRenewal->alert_start_on <= Carbon\Carbon::now()->toDateTimeString()))
                          <span class="badge bg-danger">Expired</span>
                          @endif --}}
                        </td>
                        <td><button class="btn btn-default"><i class="fa fa-envelope-dot"><a href="{{route('sms-create',  $packageRenewal->slug)}}">SmS</a></i></button>
                          <button class="btn btn-default"><i class="fa fa-envelope-dot"><a href="{{route('whatsapp-msg',  $packageRenewal->slug)}}">WhatsApp</a></i></button></td>
                      <tr>
                    @endforeach

                    @else
                    <tr>
                      <td colspan="7" class="text-center">No subscribed clients found.</td>
                    </tr>
  
                  @endif
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->

            <div class="card-footer text-left">
              <div> Subscribed Clients: {{ $packageRenewals->total() }}</div>
            </div>
            <div class="card-footer text-right">
              <nav class="d-inline-block">
                <ul class="pagination mb-0">
                {!!$packageRenewals->appends(request()->except('page'))->links()!!}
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

<script>


$(document).ready(function () {
  
    $('#checkbox-all').on('click', function(){
      if(this.checked){
        $('input[name="sale_checkbox[]"]').each(function(){
            this.checked = true;
        });
      }else{
        $('input[name="sale_checkbox[]"]').each(function(){
            this.checked = false;
        });
      }
      // var chekLength = $('input[name="sale_checkbox[]"]').length;
      
      // if(chekLength >5){
      //   console.log(document.getElementsByClassName("bulk").setAttribute("disabled", false));
      //   // document.getElementsByClassName("bulk").disabled = true;
      // }else{
      //   document.getElementsByClassName("bulk").disabled = true;
      // }
    });

    $(function () {
        var count = 0;
        var bouton = document.querySelector('.bulk');
        $('input[name="sale_checkbox[]"]').on('change', function() {
          count =  $('input[name="sale_checkbox[]"]:checked').length;
          console.log(count);
          if (count>5){
            bouton.removeAttribute('disabled');
          }
        });
    });

    
    // if(chekLength >5){
    //   document.getElementsByClassName("bulk").disabled = false;
    // }else{
    //   document.getElementsByClassName("bulk").disabled = true;
    // }

    $('#bulk-social').on('click', function(){

      var inputs = document.querySelectorAll('.phones');
      
      var res=[];
      for (var i = 0; i < inputs.length; i++) {
        if (inputs[i].checked == true){
          var pls = inputs[i].value;
          res.push(pls);
        }
      }

      var notifIds = JSON.stringify(res);
      var urlbase = "/group/social/"+notifIds;
      document.location.href=urlbase;



      // $(document).ready(function () {

      //   /* When click */
      //   $('.selectric').on('change', function (e) {
      //     e.preventDefault();
      //     $.ajaxSetup({
      //       headers: {
      //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      //       }
      //     });

      //     var notificationId[] = $(this).closest('.table-all').find('.phones').val();

      //     $.ajax({
      //       method: "GET",
      //       url: "/sms/{slug}",
      //       data: {
      //         'prod_id': notificationId,
      //       },
      //       success: function(response){
      //       }
      //     });
    });

        
    $('#bulk-sms').on('click', function(){

      var inputs = document.querySelectorAll('.phones');

      var res=[];
      for (var i = 0; i < inputs.length; i++) {
        if (inputs[i].checked == true){
          var pls = inputs[i].value;
          res.push(pls);
        }
      }

      var notifIds = JSON.stringify(res);
      var urlbase = "/group/sms/"+notifIds;
      document.location.href=urlbase;
    });
});

</script>

@endsection



