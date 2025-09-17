<?php 
    $user = Auth::user()->name;
    $role = Auth::user()->role_id;
?>
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>FITNESS GYM MANAGEMENT SYSTEM</title>
    <link rel="shortcut icon" href="{{asset('img/fv_logo.png')}}">
    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/billing.css') }}" rel="stylesheet">

    {{-- theme  --}}
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{asset('theme/plugins/fontawesome-free/css/all.min.css')}}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{asset('theme/dist/css/adminlte.min.css')}}">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

    @yield('link')
</head>
<body class="sidebar-mini text-sm">


<div class="wrapper" id="app">

<!-- Navbar -->
<nav class="main-header navbar navbar-expand text-sm navbar-dark navbar-teal" style="background: #027F9E;">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
    <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
        <a href="/home" class="nav-link"><b>Home</b> </a>
    </li>
    </ul>

<!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
    <li class="nav-item">
        <a class="dropdown-item" href="{{ route('logout') }}"
        onclick="event.preventDefault();
                        document.getElementById('logout-form').submit();">
            {{ __('Logout') }}
            <i class="fas fa-sign-out-alt"></i>
        </a>
        

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </li>
    </ul>
</nav>
<!-- /.navbar -->

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-light-secondary elevation-4" >
    <!-- Brand Logo -->
    <a href="/home" class="brand-link" style="text-align:center;">
    <img src="{{asset('img/fv_logo.png')}}" alt="FV Logo"
            style="opacity: 0.8;width: 70%; margin-left: -6%;"><br>
    <span class="brand-text font-weight-light">FITNESS MANAGEMENT SYSTEM</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
        {{-- <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image"> --}}
        </div>
        <div class="info">
        <span  style="color:#000000 !important;" class="d-block"> Logged in as :  <strong>{{ Auth::user()->name }}</strong> </span>
        </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            
        <!-- start sa client na menu -->
        <?php if($role == 0 ):?>
            <li class="nav-item has-treeview menu-close">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-user-alt white"></i>
                    <p>
                        CLIENT
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/appointment" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>CREATE APPOINTMENT</p>
                        </router-link>
                    </li>
                </ul>
                <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/appointments-booked" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>APPOINTMENTS</p>
                        </router-link>
                    </li>
                </ul>

                <!--<ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/client_profile" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>My Profile</p>
                        </router-link>
                    </li>
                </ul>-->
                <!-- <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/membership" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>MEMBERSHIP</p>
                        </router-link>
                    </li>
                </ul> -->
            </li>
            
        <?php endif;?>
        <!-- end sa client na menu -->

        <!-- start sa instructor na menu -->
        <?php if($role == 2 ):?>
            <li class="nav-item has-treeview menu-close">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-user-alt white"></i>
                    <p>
                        INSTRUCTOR
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/show-appointments" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>SHOW APPOINTMENTS</p>
                        </router-link>
                    </li>
                </ul>
                <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/for-payment" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>FOR PAYMENT</p>
                        </router-link>
                    </li>
                </ul>
                <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/sales-commission-report" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>SALES & COMMISSION</p>
                        </router-link>
                    </li>
                </ul>
        <?php endif;?>
        <!-- end sa instructor na menu -->

        <!-- start sa admin na menu -->
        <?php if($role == 1 ):?>
            <li class="nav-item has-treeview menu-close">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-user-alt white"></i>
                    <p>
                        ADMINISTRATOR
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                
                <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/appointment-verification" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>APPOINTMENT VERIFICATION</p>
                        </router-link>
                    </li>
                </ul>
                <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/membership-verification" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>MEMBER VERIFICATION</p>
                        </router-link>
                    </li>
                </ul>
                <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/user-listing" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>USER LIST</p>
                        </router-link>
                    </li>
                </ul>
                <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/package-listing" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>PACKAGE LIST</p>
                        </router-link>
                    </li>
                </ul>
                
                <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/membership-setting" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>MEMBERSHIP SETTINGS</p>
                        </router-link>
                    </li>
                </ul>
               


           <!--<li class="nav-item has-treeview menu-close">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-user-alt white"></i>
                    <p>
                        CLIENT
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/appointment" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>CREATE APPOINTMENT</p>
                        </router-link>
                    </li>
                    <li class="nav-item second-level">
                        <router-link to="/appointments-booked" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>APPOINTMENTS</p>
                        </router-link>
                    </li>
                     <li class="nav-item second-level">
                        <router-link to="/membership" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>MEMBERSHIP</p>
                        </router-link>
                    </li> 
                </ul>
            </li>

            <li class="nav-item has-treeview menu-close">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-user-alt white"></i>
                    <p>
                        INSTRUCTOR
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/show-appointments" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>SHOW APPOINTMENTS</p>
                        </router-link>
                    </li>
                </ul>
                <ul class="nav nav-treeview">
                    <li class="nav-item second-level">
                        <router-link to="/for-payment" class="nav-link"  active-class="active" exact>
                            <i class="nav-icon fas fa-edit white"></i>
                            <p>FOR PAYMENT</p>
                        </router-link>
                    </li>
                </ul>
            </li>-->
        <?php endif;?>
        <!-- end sa admin na menu -->



        </ul>
    </nav>
    <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
        <div class="col-sm-6">
            @yield('title')
        </div><!-- /.col -->
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                @yield('path')
            </ol>
        </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                @yield('body')
                <!-- <img src="{{asset('img/fv.gif')}}" style="width: 100%;position:absolute;"> -->
            
                <!-- /.card -->
                <router-view></router-view>
                <vue-progress-bar></vue-progress-bar>
        </div>
            </div>
        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    <div class="p-3">
    <h5>Title</h5>
    <p>Sidebar content</p>
    </div>
</aside>
<!-- /.control-sidebar -->

<!-- Main Footer -->
<footer class="main-footer">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">
    <!-- Anything you want -->
    </div>
    <!-- Default to the left -->
    <strong>Copyright &copy; 2022 <a href="#">FV FITNESS GYM</a>.</strong> 
    <!-- All rights reserved. -->
</footer>
</div>


{{-- theme scripts --}}
<!-- jQuery -->
<script src="{{asset('theme/plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('theme/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('theme/dist/js/adminlte.min.js')}}"></script>
@yield('script')

</body>
</html>
