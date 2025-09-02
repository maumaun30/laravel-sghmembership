<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>SGH Membership</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta content="SGH Membership" name="description" />
  <meta content="MIS Dept" name="author" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />

  <!-- App favicon -->
  <link rel="shortcut icon" href="assets/images/favicon.ico">
  
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <link href="assets/plugins/spinner/dist/ladda-themeless.min.css?ver=1.0.0" rel="stylesheet" type="text/css" /> 
  <link href="assets/plugins/notify/pnotify.core.css?ver=1.0.0" rel="stylesheet" type="text/css">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">
  
  <style>
    body {
      background: #f5f6fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .membership-card {
      max-width: 650px;
      margin: 20px auto; /* reduced margin for mobile */
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }
    .membership-header {
      background: linear-gradient(135deg, #6144ce, #8774f2);
      color: #fff;
      text-align: center;
      padding: 25px 15px;
      border-radius: 16px 16px 0 0;
    }
    .membership-header img {
      max-height: 70px;
      width: auto;
      margin-bottom: 8px;
    }
    .form-label {
      font-weight: 500;
    }
    .btn-custom {
      background: #6144ce;
      border: none;
      color: #fff;
      font-weight: 600;
      padding: 12px;
      border-radius: 10px;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background: #4b2f9e;
    }
    /* Privileges section scrollable on small screens */
    .privileges-list {
      max-height: 250px;
      overflow-y: auto;
    }
    /* Mobile typography adjustments */
    @media (max-width: 576px) {
      .membership-header h2 {
        font-size: 1.3rem;
      }
      .membership-header p {
        font-size: 0.9rem;
      }
      .card-body {
        padding: 1rem;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="card membership-card">
    <div class="membership-header">
      <img src="{{URL::to('/assets/images/default/logowithname.png')}}" alt="SGH Logo">
      <h2 class="mb-0">SGH Membership Program</h2>
      <p class="mb-0">Join & enjoy exclusive privileges</p>
    </div>
    <div class="card-body">
      <form id="membershipForm">

        <!-- Personal Info -->
        <h5 class="mb-3">Personal Information</h5>
        <div class="row g-3 mb-3">
          <div class="col-12 col-md-6">
            <label class="form-label">First Name</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" class="form-control" name="member_fname" id="member_fname" placeholder="Enter first name" >
              <div class="invalid-feedback" id="error-member_fname"></div> 
            </div>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label">Last Name</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" class="form-control" name="member_lname" id="member_lname" placeholder="Enter last name" >
              <div class="invalid-feedback" id="error-member_lname"></div> 
            </div>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" name="member_email" id="member_email" placeholder="example@email.com" >
            <div class="invalid-feedback" id="error-member_email"></div> 
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label">Contact Number</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
            <input type="text" class="form-control" name="member_contactno" id="member_contactno" placeholder="+63 912 345 6789" >
            <div class="invalid-feedback" id="error-member_contactno"></div> 
          </div>
        </div>

        <!-- Membership Details -->
        <h5 class="mb-3">Membership Details</h5>
        <div class="mb-3">
          <label class="form-label">Select Membership Card</label>
          <select class="form-select" name="card_id" id="card_id">
            <option value="">-- Select a Card --</option>
            @foreach($cards as $promo)
            <option value="{{ $promo->id }}">{{ $promo->promo_code }}</option>
            @endforeach
          </select>
          <div class="invalid-feedback" id="error-card_id"></div> 
        </div>

        <div class="border p-3 rounded mb-3 privileges-list" id="div_card_desc"></div>

        <div class="row g-3 mb-3">
          <div class="col-12 col-md-6">
            <label class="form-label">Amount</label>
            <input type="text" class="form-control" name="card_amount" id="card_amount" readonly>
            <div class="invalid-feedback" id="error-card_amount"></div> 
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label">Validity</label>
            <input type="text" class="form-control" name="validity" id="validity" readonly>
          </div>
        </div>

        <!-- Submit -->
        <div class="d-grid">
          <button id="btn_register" 
                  class="ladda-button btn btn-primary" 
                  data-style="expand-right">
              <span class="ladda-label">Register</span>
          </button>
        </div>

      </form>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/plugins/spinner/dist/spin.min.js?ver=1.0.0"></script>
<script src="assets/plugins/spinner/dist/ladda.min.js?ver=1.0.0"></script>
<script type="text/javascript" src="assets/plugins/notify/pnotify.core.js?ver=1.0.0"></script>
<script type="text/javascript" src="assets/plugins/notify/pnotify.buttons.js?ver=1.0.0"></script>
<script type="text/javascript" src="assets/plugins/notify/pnotify.nonblock.js?ver=1.0.0"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>

{!! $script ?? '' !!}
</body>
</html>
