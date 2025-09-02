<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="utf-8" />
        <title>SGH Membership</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="SGH Membership" name="description" />
        <meta content="MIS Dept" name="author" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />


        <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
        <meta http-equiv="Pragma" content="no-cache" />
        <meta http-equiv="Expires" content="-1"/>


        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

        @include('includes.css_files')
    
        <style>
        .toolbar{
            float: left;
        }

        .btn-white {
            background: white none repeat scroll 0 0;
            border: 1px solid #e7eaec;
            color: inherit;
            text-transform: none;
        }

        td.details-control {
            background: url('assets/img/Folder_Closed.png') no-repeat center center;
            cursor: pointer;
        }
        tr.details td.details-control {
            background: url('assets/img/Folder_Opened.png') no-repeat center center;
        }

        td.details-controlx {
            background: url('assets/img/xFolder_Closed.png') no-repeat center center;
            cursor: pointer;
        }
        tr.detailsx td.details-controlx {
            background: url('assets/img/xFolder_Opened.png') no-repeat center center;
        }

        .child_table{
            padding: 5px;
            border: 1px #ff0000 solid;
        }

        .glyphicon.spinning {
            animation: spin 1s infinite linear;
            -webkit-animation: spin2 1s infinite linear;
        }

        @keyframes spin {
            from { transform: scale(1) rotate(0deg); }
            to { transform: scale(1) rotate(360deg); }
        }

        @-webkit-keyframes spin2 {
            from { -webkit-transform: rotate(0deg); }
            to { -webkit-transform: rotate(360deg); }
        }
        
        .zoom-img {
          padding: 0px;
        
          transition: transform .2s; /* Animation */
          width: 30px;
          height: 30px;
          margin: 0 auto;
        }
        
        .zoom-img:hover {
          transform: scale(10.5); /* (150% zoom - Note: if the zoom is too large, it will go outside of the viewport) */
        }

        #global-loader {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.7);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .extra-claim {
            transition: all 0.3s ease;
        }
        </style>

    </head>

    <body>
        <!-- Begin page -->
        <div class="wrapper">

            <!-- Loader overlay -->
            <div id="global-loader" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(255,255,255,0.7); z-index:9999; justify-content:center; align-items:center;">
                <div class="spinner-border text-primary" role="status" style="width:3rem; height:3rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>

            <!-- ========== Topbar Start ========== -->
            <div class="navbar-custom">
                <div class="topbar container-fluid">
                    <div class="d-flex align-items-center gap-lg-2 gap-1">

                        <!-- Topbar Brand Logo -->
                        <div class="logo-topbar">
                            <!-- Logo light -->
                            <a href="#" class="logo-light">
                                <span class="logo-lg">
                                    <img src="assets/images/default/logowithname.png" alt="SGH Logo">
                                </span>
                                <span class="logo-sm">
                                    <img src="assets/images/default/logowithname.png" alt="SGH Logo">
                                </span>
                            </a>

                            <!-- Logo Dark -->
                            <a href="#" class="logo-dark">
                                <span class="logo-lg">
                                    <img src="assets/images/default/logowithname.png" alt="SGH Logo">
                                </span>
                                <span class="logo-sm">
                                    <img src="assets/images/default/logowithname.png" alt="SGH Logo">
                                </span>
                            </a>
                        </div>

                        <!-- Sidebar Menu Toggle Button -->
                        <button class="button-toggle-menu">
                            <i class="mdi mdi-menu"></i>
                        </button>

                        <!-- Horizontal Menu Toggle Button -->
                        <button class="navbar-toggle" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                            <div class="lines">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </button>
                    </div>

                    <ul class="topbar-menu d-flex align-items-center gap-3">

                 
                        <li class="d-none d-sm-inline-block">
                            <div class="nav-link" id="light-dark-mode" data-bs-toggle="tooltip" data-bs-placement="left" title="Theme Mode">
                                <i class="ri-moon-line font-22"></i>
                            </div>
                        </li>
                 

                        @guest

                        @else
                        <li class="dropdown">
                            <a class="nav-link dropdown-toggle arrow-none nav-user px-2" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                <span class="account-user-avatar">
                                    <img src="{{ Auth::user()->user_photo }}" alt="user-image" width="32" class="rounded-circle">
                                </span>
                                <span class="d-lg-flex flex-column gap-1 d-none">
                                    <h5 class="my-0">{{ Auth::user()->user_fname." ".Auth::user()->user_lname }}</h5>
                                    <h6 class="my-0 fw-normal">{{ Auth::user()->user_name }}</h6>
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated profile-dropdown">
                                <!-- item-->
                                <div class=" dropdown-header noti-title">
                                    <h6 class="text-overflow m-0">Welcome !</h6>
                                </div>

                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <i class="mdi mdi-account-circle me-1"></i>
                                    <span>My Account</span>
                                </a>

                                <!-- item-->
                                <a class="dropdown-item" href="{{ route('logout') }}" 

                                        onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();">

                                    <i class="mdi mdi-logout me-1"></i>
                                    <span>Logout</span>
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">

                                    @csrf

                                </form>
                            </div>
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
            <!-- ========== Topbar End ========== -->
            <!-- ========== Topbar End ========== -->

            <!-- ========== Left Sidebar Start ========== -->
<!-- ========== Left Sidebar Start ========== -->
            <div class="leftside-menu">

                <!-- Brand Logo Light -->
                <a href="index.html" class="logo logo-light">
                    <span class="logo-lg">
                        <img src="assets/images/default/logowithname.png" alt="SGH Logo" style="width: 90%; height: 80px; padding-top: 5px;">
                    </span>
                    <span class="logo-sm">
                        <img src="assets/images/default/logowithname.png" alt="SGH Logo" style="width: 90%; height: 80px; padding-top: 5px;">
                    </span>
                </a>

                <!-- Brand Logo Dark -->
                <a href="#" class="logo logo-dark">
                    <span class="logo-lg">
                        <img src="assets/images/default/logowithname.png" alt="SGH Logo" style="width: 90%; height: 80px; padding-top: 5px;">
                    </span>
                    <span class="logo-sm">
                        <img src="assets/images/default/logowithname.png" alt="SGH Logo" style="width: 90%; height: 80px; padding-top: 5px;">
                    </span>
                </a>

                <!-- Sidebar Hover Menu Toggle Button -->
                <div class="button-sm-hover" data-bs-toggle="tooltip" data-bs-placement="right" title="Show Full Sidebar">
                    <i class="ri-checkbox-blank-circle-line align-middle"></i>
                </div>

                <!-- Full Sidebar Menu Close Button -->
                <div class="button-close-fullsidebar">
                    <i class="ri-close-fill align-middle"></i>
                </div>

                <!-- Sidebar -left -->
                <div class="h-100" id="leftside-menu-container" data-simplebar>

                    <!--- Sidemenu -->
                    <ul class="side-nav">

                        <li class="side-nav-title">Navigation</li>
               
                        <li class="side-nav-item">
                            <a href="dashboard" class="side-nav-link">
                                <i class="uil-home-alt"></i>
                                <span> Dashboard </span>
                            </a>
                        </li>


                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarMembers" aria-expanded="true" aria-controls="sidebarMembers" class="side-nav-link">
                                <i class="uil-folder-plus"></i>
                                <span> Members </span>
                                <span class="menu-arrow"></span>
                            </a>

                            <div class="collapse show" id="sidebarMembers" style="">
                                <ul class="side-nav-second-level">

                                    <li>
                                        <a href="new-member">New Member</a>
                                    </li>
                                    <li>
                                        <a href="approval-queue">Approval Queue</a>
                                    </li>
                                    <li>
                                        <a href="member-directory">Member Directory</a>
                                    </li>

                                </ul>
                                <ul class="side-nav-second-level">
                                    <li class="side-nav-item">
                                        <a data-bs-toggle="collapse" href="#sidebarSecondLevel" aria-expanded="true" aria-controls="sidebarSecondLevel" class="">
                                            <span> Memberships </span>
                                            <span class="menu-arrow"></span>
                                        </a>
                                        <div class="collapse show" id="sidebarSecondLevel" style="">
                                            <ul class="side-nav-third-level">
                                                <li>
                                                    <a href="active-membership">Active</a>
                                                </li>
                                                <li>
                                                    <a href="expired-membership">Expired</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarMembership" aria-expanded="false" aria-controls="sidebarMembership" class="side-nav-link">
                                <i class="uil-atm-card"></i>
                                <span class=""></span>
                                <span> Membership Cards </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarMembership">
                                <ul class="side-nav-second-level">

                                    <li>
                                        <a href="privilege-types">Privilege Types</a>
                                    </li>
                                    <li>
                                        <a href="membership-cards">Cards</a>
                                    </li>

                                </ul>
                            </div>
                        </li>

                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarReferral" aria-expanded="false" aria-controls="sidebarReferral" class="side-nav-link">
                                <i class="uil-book-reader"></i>
                                <span class=""></span>
                                <span> Referral Program </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarReferral">
                                <ul class="side-nav-second-level">
                                    <li>
                                        <a href="rewards">Rewards</a>
                                    </li>
                                    <li>
                                        <a href="referrals">Referrals</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarReports" aria-expanded="false" aria-controls="sidebarReports" class="side-nav-link">
                                <i class="uil-print"></i>
                                <span class=""></span>
                                <span> Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarReports">
                                <ul class="side-nav-second-level">

                                    <li>
                                        <a href="sales-report">Sales Report</a>
                                    </li>


                                </ul>
                            </div>
                        </li>

                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarAdmin" aria-expanded="false" aria-controls="sidebarAdmin" class="side-nav-link">
                                <i class="uil-users-alt"></i>
                                <span class="total_for_approvalx "></span>
                                <span> Administrator </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarAdmin">
                                <ul class="side-nav-second-level">
                                    <li>
                                        <a href="roles">Roles and Permissions</a>
                                    </li>
                                    <li>
                                        <a href="users">Users</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                    <!--- End Sidemenu -->

                        

                    <div class="clearfix"></div>
                </div>
            </div>
            <!-- ========== Left Sidebar End ========== -->
                
            <!-- ========== Left Sidebar End ========== -->

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <div class="content-page">
                <div class="content">

                    <!-- Start Content-->
                    <div class="container-fluid">

                        

                        @yield('content')
                        

                        
                    </div> <!-- container -->

                </div> <!-- content -->

                <!-- Footer Start -->
                @include('elements.footer')
                <!-- end Footer -->

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->

        </div>
        <!-- END wrapper -->
        
        @include('includes.js_files')
        
        
        @can('active-members-create')
            <script>
                $( document ).ready(function() {

                    //$('.btn_add_member').css('display', 'block');
                });
                
            </script>
        @endcan
        
        @can('active-members-addpromo')
            <script>
                $( document ).ready(function() {
                    
                        setTimeout(function(){
                                   // $('.btn_addpromo').css('display', 'block');
                        },1500);
                    
                });
                
            </script>
        @endcan
        

        


        

        
        
        
        
        @can('partners-create')
            <script>
                $( document ).ready(function() {

                    $('.btn_add_member_by_partner').css('display', 'block');
                    
                });
                
            </script>
        @endcan
        
        
        
        @can('for-approval-members-lists')
            <script>
                $( document ).ready(function() {

                    
                    setTimeout(function(){
                        $('.private').css('display', 'block');
                    },1000);
                    
                    
                });
                
            </script>
        
        @endcan


    </body>

</html>
