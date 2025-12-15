@extends('layouts.master')
@section('styles')
<style>
.checkbox-block {
  margin-bottom: 20px;
}

.tag-list > input {
  display: inline-block;
  padding: 5px 10px;
  background-color: #f5f5f5;
  margin-right: 5px;
}
</style>
@endsection

@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Validation</h1>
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
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Fixed Header Table</h3>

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
                    <th>User</th>
                    <th>Telephone</th>
                    <th>Latest Subscription</th>
                    <th>Ending On</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($clients as $user )
                  <tr>
                    <td class="text-center">
                      <div class="custom-checkbox custom-control checkbox-block">
                        <input value="{{$user->slug}}" type="checkbox" name="sale_checkbox[]" data-checkboxes="mygroup"
                          class="custom-control-input phones" id="checkbox-{{$user->slug}}">
                        <label for="checkbox-{{$user->slug}}" class="custom-control-label">&nbsp;</label>
                      </div>
                    </td>
                    <td>{{$user->name}}</td>
                    <td>{{$user->telephone_fix_number}}</td>
                    <td>
                      @php
                      $packageAt = App\Models\PackageSale::where('client_id', $user->id)->orderBy('id',
                      'desc')->first();
                      // dd($packageAt);
                      @endphp
                      @if (is_null($packageAt))
                      Has No Subscription
                      @else
                      {{$packageAt->created_at}}
                      @endif
                    </td>
                    <td>
                      @if (is_null($packageAt))
                      Has No Subscription
                      @else
                      {{$packageAt->subscription_ends_on}}
                      @endif
                    </td>
                  </tr>
                  @endforeach
                  <tr>
                    <td>183</td>
                    <td>John Doe</td>
                    <td>11-7-2014</td>
                    <td><span class="tag tag-success">Approved</span></td>
                    <td>Bacon ipsum dolor sit amet salami venison chicken flank fatback doner.</td>
                  </tr>
                  <tr>
                    <td>219</td>
                    <td>Alexander Pierce</td>
                    <td>11-7-2014</td>
                    <td><span class="tag tag-warning">Pending</span></td>
                    <td>Bacon ipsum dolor sit amet salami venison chicken flank fatback doner.</td>
                  </tr>
                  <tr>
                    <td>657</td>
                    <td>Bob Doe</td>
                    <td>11-7-2014</td>
                    <td><span class="tag tag-primary">Approved</span></td>
                    <td>Bacon ipsum dolor sit amet salami venison chicken flank fatback doner.</td>
                  </tr>
                  <tr>
                    <td>175</td>
                    <td>Mike Doe</td>
                    <td>11-7-2014</td>
                    <td><span class="tag tag-danger">Denied</span></td>
                    <td>Bacon ipsum dolor sit amet salami venison chicken flank fatback doner.</td>
                  </tr>
                  <tr>
                    <td>134</td>
                    <td>Jim Doe</td>
                    <td>11-7-2014</td>
                    <td><span class="tag tag-success">Approved</span></td>
                    <td>Bacon ipsum dolor sit amet salami venison chicken flank fatback doner.</td>
                  </tr>
                  <tr>
                    <td>494</td>
                    <td>Victoria Doe</td>
                    <td>11-7-2014</td>
                    <td><span class="tag tag-warning">Pending</span></td>
                    <td>Bacon ipsum dolor sit amet salami venison chicken flank fatback doner.</td>
                  </tr>
                  <tr>
                    <td>832</td>
                    <td>Michael Doe</td>
                    <td>11-7-2014</td>
                    <td><span class="tag tag-primary">Approved</span></td>
                    <td>Bacon ipsum dolor sit amet salami venison chicken flank fatback doner.</td>
                  </tr>
                  <tr>
                    <td>982</td>
                    <td>Rocky Doe</td>
                    <td>11-7-2014</td>
                    <td><span class="tag tag-danger">Denied</span></td>
                    <td>Bacon ipsum dolor sit amet salami venison chicken flank fatback doner.</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
        </div>
        <!-- /.card -->
        <!-- left column -->
        <div class="col-md-6">
          <!-- jquery validation -->
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">SMS <small>jQuery Validation</small></h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form id="quickForm" method="POST" action="{{ route('sent') }}" enctype="multipart/form-data">
              @csrf
              <div class="card-body">
                <div class="form-group">
                  <label for="phone_number">Phone Number</label>
                  <input type="text" name="phone_number" value="" class="form-control tag-list" id="phone_number"
                    placeholder="Valide phone number..." autocomplete="off" required>
                </div>

                {{-- <div class="form-group"> --}}
                  {{-- <label for="phone_number">test</label> --}}
                  {{-- <input type="text" id="tag-input1"> --}}
                  {{-- <small class="text-muted">Please enter a valide clint number.</small> --}}
                {{-- </div> --}}

                <div class="form-group">
                  <label for="message">Message</label>
                  <textarea type="text" name="message" value="{{old('message')}}" class="form-control" id="message"
                    rows="4" autocomplete="off" required></textarea>
                </div>
                {{-- <div class="form-group">
                  <label for="exampleInputPassword1">Password</label>
                  <input type="password" name="password" class="form-control" id="exampleInputPassword1"
                    placeholder="Password">
                </div> --}}
                {{-- <div class="form-group mb-0">
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="terms" class="custom-control-input" id="exampleCheck1">
                    <label class="custom-control-label" for="exampleCheck1">Save this information <a href="">for
                        next time</a>.</label>
                  </div>
                </div> --}}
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

@section('scripts')
<script>
$(document).ready(function () {
  var count_checked = $('.checkbox-block').find('input:checkbox:checked').length; 
  
  // If none are checked
  // if (count_checked == 0)  {
  //   $(".tag-list span").hide();
  // }
  
  // On change - checkboxes
  $('.checkbox-block').find('input:checkbox').change(function () {
    if ($('.checkbox-block').find('input:checkbox:checked').length) {
      // $('.tag-list span').hide();
      
      $('.checkbox-block').find('input:checkbox:checked').each(function () {
        $('.tag-list input[value*="' + $(this).attr('value') + '"]').show();
      });
      
    // If none are checked  
    } else if(count_checked == 0) {
      $(".tag-list span").hide(); 
    }
  });
  
 
  $('.tag-list').find('span').click(function () { 
     
    //Find matching checkbox and uncheck it
    $('.checkbox-block').find('input:checkbox:checked[id=' + $(this).attr('data-id') + ']').prop("checked", false); 

    // Hide tag...
    $(this).hide();

  });
});
</script>
@endsection