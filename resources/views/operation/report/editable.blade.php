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
    
              {{-- <div class="card-tools">
                <div class="input-group input-group-sm" style="width: 150px;">
                  <input type="text" name="table_search" class="form-control float-right" placeholder="Search">
    
                  <div class="input-group-append">
                    <button type="submit" class="btn btn-default">
                      <i class="fas fa-search"></i>
                    </button>
                  </div>
                </div>
              </div> --}}
              {{-- <div class="float-left">
                <button class="btn btn-default bulk-button" id="bulk-social"><i class="fa fa-envelope-dot"><a href="javascript:void()">{{__('Social Broadcasting')}}</a></i></button>
                <button class="btn btn-default bulk-button" id="bulk-sms"><i class="fa fa-envelope-dot"><a href="javascript:void()">{{__('SmS Broadcasting')}}</a></i></button>
              </div> --}}
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0" style="height: 600px;">
              <table class="table table-head-fixed text-nowrap">
                <thead>
                  <tr>
                    <th>Full Name</th>
                    <th>Abonne Number</th>
                    <th>Mobile Number</th>
                    <th>Package</th>
                    <th>Subscription End date</th>
                    <th>Manager Account</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($packageRenewals as $element )
                  <tr>
                      <td>{{$element->name.'  '.$element->prenom}}</td>
                      <td>{{$element->slug}}</td>
                      <td>{{$element->mobile1}}</td>
                      <td>{{$element->sku_packages}}</td>
                      <td>{{date('Y-m-d', strtotime($element->subscription_ends_on))}}</td>
                      <td>{{' '}}</td>
                      <td><button class="btn btn-default"><i class="fa fa-envelope-dot"><a href="{{route('update-aboner', $element->slug)}}">{{__('Modify')}}</a></i></button></td>
                  </tr>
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

