<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="utf-8" />
        <title>SGH Membership</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Infiniperks" name="description" />
        <meta content="Coderthemes" name="author" />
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


        </style>

    </head>

    <body>
        <!-- Begin page -->
        <div class="wrapper">

            
            <!-- ========== Topbar Start ========== -->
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
                            <a data-bs-toggle="collapse" href="#sidebarMembers" aria-expanded="false" aria-controls="sidebarMembers" class="side-nav-link">
                                <i class="uil-users-alt"></i>
                                <span class="total_for_approvalx "></span>
                                <span> Members </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarMembers">
                                <ul class="side-nav-second-level">

                                    <li>
                                        <a href="members">Approved Members</a>
                                    </li>

                                </ul>
                            </div>
                        </li>

               
           

                        @canany(['active-members-lists', 'members-list-search', 'for-approval-members-lists', 'inactive-members-lists'])
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarMembers" aria-expanded="false" aria-controls="sidebarMembers" class="side-nav-link">
                                <i class="uil-users-alt"></i>
                                <span class="total_for_approvalx "></span>
                                <span> Members </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarMembers">
                                <ul class="side-nav-second-level">
                                    @can('active-members-lists')
                                    <li>
                                        <a href="members">Approved Members</a>
                                    </li>
                                    @endcan

                                    @can('members-list-search')

                                    <li>
                                        <a href="activemembers">Search Members</a>
                                    </li>

                                    @endcan


                                    @can('for-approval-members-lists')
                                    <li>
                                        <a href="members-forapproval">For Approval (SGH) <span class="total_for_approvalx"></span></a>
                                    </li>
                                    @endcan
                                    @can('inactive-members-lists')
                                    <li style="display:none;">
                                        <a href="members-inactive">Inactive</a>
                                    </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                        @endcanany

                        @canany(['partners-lists', 'partner-for-approval-members-lists'])
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarPartners" aria-expanded="false" aria-controls="sidebarPartners" class="side-nav-link">
                                <i class="uil-users-alt"></i>
                                <span class="total_for_approvalx "></span>
                                <span> Partners </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarPartners">
                                <ul class="side-nav-second-level">
                                    @can('partners-lists')
                                    <li class="side-nav-item">
                                        <a href="partners" class="side-nav-link">

                                           Unapproved Members 
                                        </a>
                                    </li>
                                    @endcan
                                    @can('partner-for-approval-members-lists')
                                    <li class="side-nav-item">
                                        <a href="members-forapprovalpartners" class="side-nav-link">

                                           For Approval (Partners) 
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                        @endcanany

                        @can('slider-lists')
                        <li class="side-nav-item">
                            <a href="sliders" class="side-nav-link">
                                <i class="uil-picture"></i>
                                <span> Promotions </span>
                            </a>
                        </li>
                        @endcan

                        @can('faqs-list')
                        <li class="side-nav-item">
                            <a href="faqs" class="side-nav-link">
                                <i class="uil-question-circle"></i>
                                <span> Faqs </span>
                            </a>
                        </li>
                        @endcan
                        
                        @can('ambassadors-lists')
                        <li class="side-nav-item">
                            <a href="ambassadors" class="side-nav-link">
                                <i class="uil-building"></i>
                                <span> Ambassadors </span>
                            </a>
                        </li>
                        @endcan


                        @can('notifications-lists')
                        <li class="side-nav-item">
                            <a href="notifications" class="side-nav-link">
                                <i class="uil-bell"></i>
                                <span>Emails and Push Notifs</span>
                            </a>
                        </li>
                        @endcan

                        @can('emailblast-list')
                        <li class="side-nav-item" style="display: none;">
                            <a href="emailblast" class="side-nav-link">
                                <i class="uil-envelope"></i>
                                <span>Email Blast</span>
                            </a>
                        </li>
                        @endcan

                        @canany(['referrals-list', 'promopoints-list'])
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarReferral" aria-expanded="false" aria-controls="sidebarReferral" class="side-nav-link">
                                <i class="uil-book-reader "></i>
                                <span> Referral Program</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarReferral">
                                <ul class="side-nav-second-level">
                                    @can('referrals-list')
                                    <li class="side-nav-item">
                                        <a href="referrals" class="side-nav-link">

                                           Referrals 
                                        </a>
                                    </li>
                                    @endcan
                                    @can('promopoints-list')
                                    <li class="side-nav-item">
                                        <a href="promopoints" class="side-nav-link">

                                           Card Points
                                        </a>
                                    </li>
                                    @endcan
                                    @can('rewards-list')
                                    <li class="side-nav-item">
                                        <a href="rewards" class="side-nav-link">

                                           Rewards
                                        </a>
                                    </li>
                                    @endcan
                                    
                                    
                                </ul>
                            </div>
                        </li>
                        @endcanany
                 
                        @canany(['salesreport-list', 'pointshistory-list'])
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarReport" aria-expanded="false" aria-controls="sidebarReport" class="side-nav-link">
                                <i class="uil-print"></i>
                                <span> Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarReport">
                                <ul class="side-nav-second-level">
                                    @can('salesreport-list')
                                    <li class="side-nav-item">
                                        <a href="salesreport" class="side-nav-link">

                                           Sales Report 
                                        </a>
                                    </li>
                                    @endcan
                                    @can('pointshistory-list')
                                    <li class="side-nav-item">
                                        <a href="pointshistory" class="side-nav-link">

                                           Referral Points
                                        </a>
                                    </li>
                                    @endcan

                                </ul>
                            </div>
                        </li>
                        @endcanany


                        @can('master_file-promo-lists')
                        <li class="side-nav-title">MASTER FILES</li>

                        <li class="side-nav-item">
                            <a href="promos" class="side-nav-link">
                                <i class="uil-atm-card"></i>
                                <span> Cards</span>
                            </a>
                        </li>
                        @endcan

                        @can('master_file-types-lists')
                        <li class="side-nav-item">
                            <a href="typesofprivileges" class="side-nav-link">
                                <i class="uil-tag"></i>
                                <span> Categories </span>
                            </a>
                        </li>
                        @endcan

                        @can('master_file-privileges-lists')
                        <li class="side-nav-item">
                            <a href="listsofprivileges" class="side-nav-link">
                                <i class="uil-gift"></i>
                                <span>Privileges </span>
                            </a>
                        </li>
                        @endcan

    
                        <li class="side-nav-item" style="display: none;">
                            <a href="partners" class="side-nav-link">
                                <i class="uil-user-square"></i>
                                <span> Partners </span>
                            </a>
                        </li>
                    

                        @can('departments-lists')
                        <li class="side-nav-title">MAINTENANCE</li>

                        <li class="side-nav-item">
                            <a href="departments" class="side-nav-link">
                                <i class="uil-building"></i>
                                <span> Departments </span>
                            </a>
                        </li>
                        @endcan

                        @can('positions-lists')
                        <li class="side-nav-item">
                            <a href="positions" class="side-nav-link">
                                <i class="uil-user-check"></i>
                                <span> Positions </span>
                            </a>
                        </li>
                        @endcan

                        @can('profile-lists')
                        <li class="side-nav-title">SETTINGS</li>
                        <li class="side-nav-item">
                            <a href="profile" class="side-nav-link">
                                <i class=" uil-user-plus"></i>
                                <span> User Profile </span>
                            </a>
                        </li>
                        @endcan
                  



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
