<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Report {{Carbon\Carbon::now()}}</title>
  <link rel="stylesheet" href="{{asset('assets/css/jquery.dataTables.min.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="{{asset('assets/css/buttons.dataTables.min.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="{{asset('assets/css/report.css')}}" rel="stylesheet">
</head>
<body style="padding: 50px;">
    <!-- Unicons CSS -->
  {{-- <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css" /> --}}
  <nav class="nav">
    <i class="uil uil-bars navOpenBtn"></i>
    <a href="javascript:void()" class="logo">AZSATCOM</a>

    <ul class="nav-links">
      <i class="uil uil-times navCloseBtn"></i>
      <li><a href="{{route('dashboard')}}">Home</a></li>
      {{-- <li><a href="#">Services</a></li>
      <li><a href="#">Products</a></li>
      <li><a href="#">About Us</a></li>
      <li><a href="#">Contact Us</a></li> --}}
    </ul>

    <i class="uil uil-search search-icon" id="searchIcon"></i>
    <div class="search-box">
      <i class="uil uil-search search-icon"></i>
      <input type="text" placeholder="Search here..." />
    </div>
  </nav>
  {{-- <div class="card"> --}}
  <section class="forms">
    <div class="container-fluid">
        <h3 class="card-title">Search periode</h3>

        <form class="form-inline" id="quickForm" method="POST" action="{{ route('search') }}" enctype="multipart/form-data">
          @csrf
            <label for="pwd">From:</label>
            <input type="date" name="search_from" class="form-control float-right" placeholder="Search Date From" autocomplete="on">
            <label for="pwd">To:</label>
            <input type="date" name="search_to" class="form-control float-right" placeholder="Search Date To" autocomplete="on">
            <button type="submit" class="button"><span>Search</span></button>
        </form>
    </div>
    <table id="example" class="display nowrap" style="width:100%">
      <thead>
          <tr>
              <th>Full Name</th>
              <th>Abonne Number</th>
              <th>Mobile Number</th>
              <th>Package</th>
              <th>Subscription End date</th>
              <th>Amount Paid</th>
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
            <td>$320,800</td>
        </tr>
        @endforeach
      </tbody>
      <tfoot>
          <tr>
              <th>Full Name</th>
              <th>Abonne Number</th>
              <th>Mobile Number</th>
              <th>Package</th>
              <th>Subscription End date</th>
              <th>Amount Paid</th>
          </tr>
      </tfoot>
    </table>
  </section>

  <script src="{{asset('assets/js/jquery-3.5.1.js')}}"></script>
  <script src="{{asset('assets/js/jquery.dataTables.min.js')}}"></script>
  <script src="{{asset('assets/js/dataTables.buttons.min.js')}}"></script>
  <script src="{{asset('assets/js/jszip.min.js')}}"></script>
  <script src="{{asset('assets/js/pdfmake.min.js')}}"></script>
  <script src="{{asset('assets/js/vfs_fonts.js')}}"></script>
  <script src="{{asset('assets/js/buttons.html5.min.js')}}"></script>
  <script src="{{asset('assets/js/buttons.print.min.js')}}"></script>
  <script src="{{asset('assets/js/report.js')}}"></script>

  <script type="text/javascript">
    $(document).ready(function() {
        $('#example').DataTable( {
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        } );
    } );
  </script>
</body>
</html>