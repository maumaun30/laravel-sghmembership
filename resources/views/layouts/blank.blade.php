@extends('layouts.default')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <!--<ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                    <li class="breadcrumb-item active">Departments</li>
                </ol>-->
            </div>
            <h4 class="page-title">Hotel Room Types</h4>

        </div>
    </div>
</div>
<!-- end page title -->
<style>
    .status-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin: 0 auto;
    }
    .status-green { background-color: #28a745; }
    .status-red { background-color: #dc3545; }
    .status-gray { background-color: #adb5bd; }
</style>
<div class="row" id="div_list">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="header-title mb-0">List</h4>
                    <button id="btn_add" type="button" class="btn btn-primary">Add Room Type</button>
                </div>

                <div class="tab-content">
                    <div class="tab-pane show active" id="alt-pagination-preview">
                        <table id="tbl_room_types" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Room Type</th>
                                    <th>Description</th>
                                    <th class="text-center" style="width: 110px;">Capacity</th>
                                    <th class="text-end" style="width: 120px;">Price</th>
                                    <th class="text-center" style="width: 90px;">Active</th>
                                    <th class="text-center" style="width: 90px;">Deleted</th>
                                    <th style="width: 140px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div> <!-- end preview-->
                </div> <!-- end tab-content-->

            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
</div> <!-- end row-->

<!-- Form row -->
<div class="row" id="div_input" style="display: none;">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">Room Type Details</h4>

                <div class="tab-content">
                    <div class="tab-pane show active" id="form-row-preview">
                        <form>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="rt_name" class="form-label">Room Type Name</label>
                                        <input type="text" class="form-control" id="rt_name" name="rt_name" placeholder="e.g., Deluxe Suite">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="rt_capacity" class="form-label">Capacity</label>
                                        <div class="input-group">
                                            <input type="number" min="1" step="1" class="form-control" id="rt_capacity" name="rt_capacity" placeholder="e.g., 2">
                                            <span class="input-group-text">guests</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="rt_desc" class="form-label">Description</label>
                                        <textarea class="form-control" id="rt_desc" name="rt_desc" placeholder="Short description"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="rt_price" class="form-label">Price per Night</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" min="0" step="0.01" class="form-control" id="rt_price" name="rt_price" placeholder="e.g., 149.00">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3 form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="rt_active" name="rt_active" checked>
                                        <label class="form-check-label" for="rt_active">Active</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="rt_deleted" name="rt_deleted">
                                        <label class="form-check-label" for="rt_deleted">Deleted</label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button id="btn_save" type="button" class="btn btn-primary ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l"><span class=""></span>Save</button>
                                <button id="btn_cancel" type="button" class="btn btn-light">Cancel</button>
                            </div>
                        </form>
                    </div> <!-- end preview-->

                </div> <!-- end tab-content-->

            </div> <!-- end card-body -->
        </div> <!-- end card-->
    </div> <!-- end col -->
</div>
<!-- end row -->


<div id="modal_confirmation" class="modal fade" tabindex="-1" role="dialog"><!--modal-->
    <div class="modal-dialog modal-sm">
        <div class="modal-content"><!--content-->
            <div class="modal-header">
                <h4 class="modal-title"><span id="modal_mode"> </span>Confirm Deletion</h4>

            </div>

            <div class="modal-body">
                <p id="modal-body-message">Are you sure ?</p>
            </div>

            <div class="modal-footer">
                <button id="btn_yes" type="button" class="btn btn-danger" data-dismiss="modal">Yes</button>
                <button id="btn_close" type="button" class="btn btn-default" data-dismiss="modal">No</button>
            </div>
        </div><!--content-->
    </div>
</div><!---modal-->
@endsection

@php($script = new \Illuminate\Support\HtmlString(<<<'SCRIPT'
<script>
$(function(){
    // initialize datatable with sample in-memory data
    var table = $('#tbl_room_types').DataTable({
        data: [],
        columns: [
            { data: 'name' },
            { data: 'desc' },
            { data: 'capacity', className: 'text-center', render: function(data){ return (data != null ? data : '-') } },
            { data: 'price', className: 'text-end', render: function(data){
                var n = Number(data);
                if (isNaN(n)) return '-';
                try {
                    return new Intl.NumberFormat(undefined, { style: 'currency', currency: 'USD', minimumFractionDigits: 2 }).format(n);
                } catch (e) {
                    return n.toFixed(2);
                }
            } },
            { data: 'is_active', className: 'text-center', render: function(data){
                var val = !!data; var cls = val ? 'status-green' : 'status-gray'; var title = val ? 'Active' : 'Inactive';
                return '<span class="status-dot '+cls+'" title="'+title+'"></span>';
            } },
            { data: 'is_deleted', className: 'text-center', render: function(data){
                var val = !!data; var cls = val ? 'status-red' : 'status-gray'; var title = val ? 'Deleted' : 'Not deleted';
                return '<span class="status-dot '+cls+'" title="'+title+'"></span>';
            } },
            { data: null, orderable: false, render: function(){
                return '<button class="btn btn-xs btn-outline-secondary btn-edit">Edit</button> ' +
                       '<button class="btn btn-xs btn-outline-danger btn-delete">Delete</button>';
            }}
        ]
    });

    // initialize Summernote for description
    var $desc = $('#rt_desc');
    if ($desc.length && typeof $desc.summernote === 'function') {
        $desc.summernote({
            placeholder: 'Short description',
            height: 180,
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link']],
                ['view', ['codeview']]
            ]
        });
    }

    // demo dataset (client-side only)
    var seed = [
        { name: 'Deluxe Queen', desc: '1 queen bed, up to 2 guests', capacity: 2, price: 129.00, is_active: true, is_deleted: false },
        { name: 'Deluxe King', desc: '1 king bed, city view', capacity: 2, price: 149.00, is_active: true, is_deleted: false },
        { name: 'Suite', desc: 'Separate living area, 1 king bed', capacity: 3, price: 199.00, is_active: false, is_deleted: true }
    ];
    table.clear().rows.add(seed).draw();

    $('#btn_add').on('click', function(){
        $('#rt_name').val('');
        $('#rt_capacity').val('');
        $('#rt_price').val('');
        $('#rt_active').prop('checked', true);
        $('#rt_deleted').prop('checked', false);
        if ($desc.data('summernote')) {
            $desc.summernote('code', '');
        } else {
            $desc.val('');
        }
        $('#div_list').hide();
        $('#div_input').show();
    });

    $('#btn_cancel').on('click', function(){
        $('#div_input').hide();
        $('#div_list').show();
    });

    $('#btn_save').on('click', function(){
        var name = ($('#rt_name').val()||'').trim();
        var capacity = parseInt(($('#rt_capacity').val()||'').trim(), 10);
        var price = parseFloat(($('#rt_price').val()||'').trim());
        var is_active = $('#rt_active').is(':checked');
        var is_deleted = $('#rt_deleted').is(':checked');
        var desc = $desc.data('summernote') ? ($desc.summernote('code')||'').trim() : (($desc.val()||'').trim());
        if(!name){
            new PNotify({ title: 'Validation', text: 'Room Type Name is required.', type: 'error' });
            return;
        }
        if(!(capacity > 0)){
            new PNotify({ title: 'Validation', text: 'Capacity must be a positive number.', type: 'error' });
            return;
        }
        if(!(price >= 0)){
            new PNotify({ title: 'Validation', text: 'Price must be zero or a positive number.', type: 'error' });
            return;
        }
        table.row.add({ name: name, desc: desc, capacity: capacity, price: price, is_active: is_active, is_deleted: is_deleted }).draw();
        new PNotify({ title: 'Saved', text: 'Room type added (client-side demo).', type: 'success' });
        $('#div_input').hide();
        $('#div_list').show();
    });

    $('#tbl_room_types').on('click', '.btn-delete', function(){
        var row = table.row($(this).closest('tr'));
        $('#modal_confirmation').modal('show');
        $('#btn_yes').off('click').on('click', function(){
            row.remove().draw();
            $('#modal_confirmation').modal('hide');
        });
    });

    $('#tbl_room_types').on('click', '.btn-edit', function(){
        var data = table.row($(this).closest('tr')).data();
        $('#rt_name').val(data.name);
        $('#rt_capacity').val(data.capacity != null ? data.capacity : '');
        $('#rt_price').val(data.price != null ? data.price : '');
        $('#rt_active').prop('checked', data.is_active === true);
        $('#rt_deleted').prop('checked', data.is_deleted === true);
        if ($desc.data('summernote')) {
            $desc.summernote('code', data.desc || '');
        } else {
            $desc.val(data.desc || '');
        }
        $('#div_list').hide();
        $('#div_input').show();
    });
});
</script>
SCRIPT)))
