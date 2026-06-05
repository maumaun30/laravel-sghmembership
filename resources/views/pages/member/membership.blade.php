@extends('layouts.default')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Membership Privileges</h4>
        </div>
    </div>
</div>
<input type="hidden" name="member_promo_id" id="member_promo_id" value="{{ $member_promo_id }}">  
<div id="membership-container"></div>


<script>
    window.history.pushState(null, "", window.location.href);
	window.onpopstate = function () {
	    window.history.pushState(null, "", window.location.href);
	};
</script>
@endsection
