<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Azsatcom | Welcome</title>

  <!-- Google Font: Source Sans Pro -->
  {{--
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback"> --}}
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{asset('assets/css/all.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('assets/css/adminlte.min.css')}}">

  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>
  @livewireStyles
  @yield('styles')
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fa fa-bars"></i></a>
        </li>
        {{-- <li class="nav-item d-none d-sm-inline-block">
          <a href="index3.html" class="nav-link">Home</a>
        </li> --}}
      </ul>

      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto" id="here">
        <!-- Navbar Search -->
        {{-- <li class="nav-item">
          <a class="nav-link" data-widget="navbar-search" href="#" role="button">
            <i class="fas fa-search"></i>
          </a>
          <div class="navbar-search-block">
            <form class="form-inline">
              <div class="input-group input-group-sm">
                <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                  <button class="btn btn-navbar" type="submit">
                    <i class="fas fa-search"></i>
                  </button>
                  <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </li> --}}

        <!-- Messages Dropdown Menu -->
        @php
          if(!is_null(App\Models\PackageSale::get())){
            $subscriptionDeadLines = DB::table('package_sales')->where([['alert_start_on', '<', (Carbon\Carbon::now()->
              add(-1, 'day'))->toDateTimeString()], ['subscription_ends_on', '>=', (Carbon\Carbon::now()->
              add(-1, 'day'))->toDateTimeString()], ['reminder_sent', '=', false]])->orderBy('id', 'desc')->get();
            // dd($subscriptionDeadLines);
          }
        @endphp
        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="javascript:void()">
            <i class="fa fa-bell"></i>
            @if (!is_null($subscriptionDeadLines))
            <span class="badge badge-danger navbar-badge">{{__(count($subscriptionDeadLines))}}</span>
            @else
            <span class="badge navbar-badge"></span>
            @endif
            {{-- () ? () : () --}}
          </a>
          {{-- <form id="updateDeadLine" action="{{route('updateDeadLine.sale')}}" method="POST"
            style="display: none;"> && $valuesIn->reminder_sent == false
            @csrf
            @method('PUT')
          </form> --}}
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            @if (count($subscriptionDeadLines)!=0)
            <a href="{{route('renewals')}}" class="dropdown-item dropdown-footer">See All Messages</a>
              @foreach ($subscriptionDeadLines as $valuesIn)
                @if ($valuesIn->subscription_ends_on != Carbon\Carbon::now()->toDateTimeString())
                  <a href="javascript:void(0)" class="dropdown-item">
                    <!-- Message Start -->
                    <div class="media">
                      {{-- <img src="dist/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle"> --}}
                      <div class="media-body">
                        <h3 class="dropdown-item-title" style="cursor: pointer;">

                          {{-- <form id="updateDeadLine" action="{{route('updateDeadLine')}}" method="POST"
                            style="display: none;">
                            @csrf --}}
                            <input type="hidden" name="prod_id" class="prod_id" value="{{$valuesIn->id}}">

                            {{--
                          </form> --}}
                          {{App\Models\Client::where('id', $valuesIn->client_id)->first()->name}}
                          <button type="btn" class="float-right close close-button" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                          {{-- <span class="float-right text-sm text-danger"><i class="fa fa-star"></i></span> --}}
                        </h3>
                        {{-- <p class="text-sm">Call me whenever you can...</p> --}}
                        <p class="text-sm text-muted"><i class="fa fa-clock mr-1"></i> {{date('Y-m-d',
                          strtotime($valuesIn->subscription_ends_on))}}</p>
                      </div>
                    </div>
                    <!-- Message End -->
                  </a>
                  <div class="dropdown-divider"></div>
                  {{-- @else
                  <a href="#" class="dropdown-item">
                    <!-- Message Start -->
                    <div class="media">
                      <div class="media-body">
                        <h3 class="dropdown-item-title">{{__('Check the Dashboard for Details')}}
                        </h3>
                      </div>
                    </div>
                    <!-- Message End -->
                  </a>
                  <div class="dropdown-divider"></div> --}}
                @endif
              @endforeach
            @else                
              <a href="{{route('renewals')}}" class="dropdown-item dropdown-footer">See All Messages</a>
            @endif

            {{-- <a href="#" class="dropdown-item">
              <!-- Message Start -->
              <div class="media">
                <img src="dist/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle">
                <div class="media-body">
                  <h3 class="dropdown-item-title">
                    Brad Diesel
                    <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                  </h3>
                  <p class="text-sm">Call me whenever you can...</p>
                  <p class="text-sm text-muted"><i class="fa fa-clock mr-1"></i> 4 Hours Ago</p>
                </div>
              </div>
              <!-- Message End -->
            </a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item">
              <!-- Message Start -->
              <div class="media">
                <img src="dist/img/user8-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
                <div class="media-body">
                  <h3 class="dropdown-item-title">
                    John Pierce
                    <span class="float-right text-sm text-muted"><i class="fas fa-star"></i></span>
                  </h3>
                  <p class="text-sm">I got your message bro</p>
                  <p class="text-sm text-muted"><i class="fa fa-clock mr-1"></i> 4 Hours Ago</p>
                </div>
              </div>
              <!-- Message End -->
            </a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item">
              <!-- Message Start -->
              <div class="media">
                <img src="dist/img/user3-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
                <div class="media-body">
                  <h3 class="dropdown-item-title">
                    Nora Silvester
                    <span class="float-right text-sm text-warning"><i class="fas fa-star"></i></span>
                  </h3>
                  <p class="text-sm">The subject goes here</p>
                  <p class="text-sm text-muted"><i class="fa fa-clock mr-1"></i> 4 Hours Ago</p>
                </div>
              </div>
              <!-- Message End -->
            </a>
            <div class="dropdown-divider"></div> --}}
          </div>
        </li>
        <!-- Notifications Dropdown Menu -->
        <li class="nav-item">
          <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
            <i class="fa fa-th-large"></i>
          </a>
        </li>
      </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Brand Logo -->
      <a href="javascript:void(0)" class="brand-link">
        <img src="" alt="" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">AZSATCOM</span>
      </a>

      <!-- Sidebar -->
      <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
          <div class="image">
            <img src="{{ asset('assets/img/female2_32.png') }}" class="img-circle elevation-2" alt="User Image">
          </div>
          <div class="info">
            <a href="" class="d-block">{{Auth::user()->name}}</a>
          </div>
        </div>

        <!-- SidebarSearch Form -->


        <!-- Sidebar Menu -->
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            <li class="nav-item menu-open">
              <!-- <a href="#" class="nav-link active">
                <i class="nav-icon fa fa-tachometer"></i>
                <p>
                  Starter Here
                  <i class="right fa fa-angle-left"></i>
                </p>
              </a> -->
              <!-- <ul class="nav nav-treeview"> -->


                @if (Auth::user()->role_id == 2)
                  <li class="nav-item">
                    <a href="{{route('create.brand')}}" class="nav-link {{ request()->routeIs('create.brand') ? 'active' : '' }}">
                      <i class='fas fa-satellite nav-icon' style='font-size:36px'></i>
                      <p>Add Antennas</p>
                    </a>
                  </li>
                  @if (count(App\Models\AntennaBrand::get())==0)
                  <li class="nav-item">
                    <a href="{{route('create.brand')}}" class="nav-link {{ request()->routeIs('create.brand') ? 'active' : '' }}">
                      <i class="fa fa-satellite-dish nav-icon"></i>
                      <p>Add Antennas First</p>
                    </a>
                  </li>
                  @else
                  <li class="nav-item">
                    <a href="{{route('create.category')}}" class="nav-link {{ request()->routeIs('create.category') ? 'active' : '' }}">
                      <i class="fa fa-tv nav-icon"></i>
                      <p>Add Package Category</p>
                    </a>
                  </li>
                  @endif
                @endif




                @if (Auth::user()->role_id == 1)

                  <li class="nav-item">
                    <a href="{{route('register')}}" class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}">
                      <i class="fa fa-user nav-icon"></i>
                      <p>Add New User</p>
                    </a>
                  </li>
              
                @endif

                <li class="nav-item">
                  <a href="{{route('update')}}" class="nav-link {{ request()->routeIs('update') ? 'active' : '' }}">
                    <i class="nav-icon fa fa-th"></i>
                    <p>
                      All Subscribers
                      {{-- <span class="right badge badge-danger">New</span> --}}
                    </p>
                  </a>
                </li>
                <li class="nav-item">
                  <livewire:store-client />
                  {{-- @include('livewire.store-client') --}}
                </li>            
                <li class="nav-item">
                  <a href="{{route('expires')}}" class="nav-link {{ request()->routeIs('expires') ? 'active' : '' }}">
                    <i class="fa fa-circle-o nav-icon"></i>
                    <p>Expired Subscriptions</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{route('sms-list')}}" class="nav-link {{ request()->routeIs('sms-list') ? 'active' : '' }}">
                    <i class="fa fa-circle nav-icon"></i>
                    <p>All SmS Sent</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{route('report')}}" class="nav-link {{ request()->routeIs('report') ? 'active' : '' }}">
                    <i class="fa fa-flag nav-icon"></i>
                    <p>Generate Report</p>
                  </a>
                </li>

              <!-- </ul> -->
            </li>

            
          </ul>
        </nav>
        <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
    </aside>

    @yield('content')

    <!-- Control Sidebar-->
    <aside class="control-sidebar control-sidebar-dark">
      <!-- Control sidebar content goes here -->
      <div class="p-3">
        @if (Route::has('login'))
        <div class="hidden fixed top-0 right-0 px-6 py-4 sm:block">
          @auth
          {{-- <a href="{{ url('/home') }}" class="text-sm text-gray-700 dark:text-gray-500 underline">Home</a> --}}
          <a href="{{ route('logout') }}" class="text-sm text-gray-700 dark:text-gray-500 underline">Logout</a>
          @else
          <a href="{{ route('login') }}" class="text-sm text-gray-700 dark:text-gray-500 underline">Log in</a>

          @if (Route::has('register'))
          <a href="{{ route('register') }}" class="ml-4 text-sm text-gray-700 dark:text-gray-500 underline">Register</a>
          @endif
          @endauth
        </div>
        @endif
      </div>
    </aside>
    <!-- /.control-sidebar -->

    <!-- Main Footer -->
    <footer class="main-footer">
      <!-- To the right -->
      <div class="float-right d-none d-sm-inline">
        Anything you want
      </div>
      <!-- Default to the left -->
      <strong>Copyright &copy; 2022 <a href="javascript:void(0)">Be Happy</a>.</strong> All rights reserved.
    </footer>
  </div>
  <!-- ./wrapper -->


  <!-- REQUIRED SCRIPTS -->
  @livewireScripts
  <!-- jQuery -->
  <script src="{{asset('assets/js/jquery.min.js')}}"></script>
  <!-- Bootstrap 4 -->
  <script src="{{asset('assets/js/bootstrap.bundle.min.js')}}"></script>
  <!-- AdminLTE App -->
  <script src="{{asset('assets/js/adminlte.min.js')}}"></script>
  <script src="{{asset('assets/js/custom.js')}}"></script>
  <script src="{{asset('//cdn.jsdelivr.net/npm/sweetalert2@11')}}"></script>

  <script>
    window.addEventListener('hashchange', event =>{
      Swal.fire(
        'Good job!',
        'Client Successfuly Stored!',
        'success'
      )
    });
    window.addEventListener('hasnotchange', event =>{
      Swal.fire(
        'Good job!',
        'Client Successfuly Stored!',
        'error'
      )
    });
  </script>
  @yield('scripts')

  @include('sweetalert::alert')
</body>

</html>