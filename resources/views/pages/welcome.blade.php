<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>SGH Membership</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  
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
              <input type="text" class="form-control" name="member_fname" placeholder="Enter first name" required>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label">Last Name</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" class="form-control" name="member_lname" placeholder="Enter last name" required>
            </div>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" name="member_email" placeholder="example@email.com" required>
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label">Contact Number</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
            <input type="text" class="form-control" name="member_contactno" placeholder="+63 912 345 6789" required>
          </div>
        </div>

        <!-- Membership Details -->
        <h5 class="mb-3">Membership Details</h5>
        <div class="mb-3">
          <label class="form-label">Select Membership Card</label>
          <select class="form-select" name="promo_id" required>
            <option value="">-- Select a Card --</option>
          </select>
        </div>

        <div class="border p-3 rounded mb-3 privileges-list">
          <h6 class="fw-bold mb-3">Membership Privileges</h6>
          <ul class="list-group list-group-flush small">
            <li class="list-group-item">
              <h6 class="fw-bold mb-1">Food</h6>
              <p class="mb-1">15% discount on À la carte items (max ₱3,000 discount)</p>
              <small class="text-muted">Once a day per outlet</small>
            </li>
            <li class="list-group-item">
              <p class="mb-1">Birthday Treat – special freebies during birth month</p>
              <small class="text-muted">One-time use per outlet</small>
            </li>
            <li class="list-group-item">
              <h6 class="fw-bold mb-1">Accommodation</h6>
              <p class="mb-1">30% off best available rate for all room types</p>
              <small class="text-muted">Unlimited</small>
            </li>
            <li class="list-group-item">
              <p class="mb-1">10% OFF banquets/events above ₱50,000</p>
              <small class="text-muted">Unlimited</small>
            </li>
            <li class="list-group-item">
              <p class="mb-1">1 Complimentary overnight stay with breakfast</p>
              <small class="text-muted">One-time use</small>
            </li>
            <li class="list-group-item">
              <p class="mb-1">50% off best available rate during birth month</p>
              <small class="text-muted">One-time use</small>
            </li>
            <li class="list-group-item">
              <p class="mb-1">1 Complimentary room upgrade</p>
              <small class="text-muted">One-time use</small>
            </li>
          </ul>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-12 col-md-6">
            <label class="form-label">Amount</label>
            <input type="text" class="form-control" name="promo_amount" id="promo_amount" readonly>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label">Validity</label>
            <input type="text" class="form-control" name="validity" id="validity" readonly>
          </div>
        </div>

        <!-- Hidden -->
        <input type="hidden" name="referral_code" value="">

        <!-- Submit -->
        <div class="d-grid">
          <button type="submit" class="btn btn-custom">
            <i class="bi bi-check-circle me-2"></i>Submit Membership
          </button>
        </div>

      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
