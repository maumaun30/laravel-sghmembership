<meta name="csrf-token" content="{{ csrf_token() }}" />
<center>
    <table width="100%" style="font-family: tahoma;">
        <tbody>
        <tr>
            <td>
                <br />

                <div class="tab-container tab-left tab-default">
                    <ul class="nav nav-tabs">
                        <li class="active" style="padding-left: 10px;"><a href="#" data-toggle="tab"><i class="uil uil-bars"></i></a></li>

                    </ul>
                    <div class="tab-content"  id="permissions_<?php echo $role_id; ?>"  style="margin-left: 200px; margin-right: 200px;">
                        <div class="tab-pane show active" id="alt-pagination-preview">
                            <form id="frm_permissions_<?php echo $role_id; ?>">

                                <input type="hidden" name="role_id" value="<?php echo $role_id; ?>">

                                <table class="table table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            
                                            <th width="80%">Permissions</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                                <tr style="border: 1px solid lightgray;">
                                                    <td style="padding-left: 50px;">
                                                        <input type="checkbox" id="checkAll">&emsp;Select All
                                                    </td>
                                                </tr>
                                                @foreach($permission as $value)
                                                    <tr style="border: 1px solid lightgray;">
                                                        
                                                        <td style="padding-left: 50px;">
                                                            <label><input name="permission[]" type="checkbox" class="name" <?php echo in_array($value->id, $rolePermissions) ? 'checked' : ''; ?> value="{{ floatval($value->id) }}">&emsp;&emsp;{{ $value->name }}</label>

                                                        </td>
                                                    </tr>
                                                @endforeach
                                        </tbody>
                                </table>    
                            </form>     
  
                            <?php if(Auth::user()->role_id == '1' || Auth::user()->role_id == '2'){ $style = 'display : block;'; } else { $style = 'display : none;'; } ?>
                            <div class="row mt-3" style="margin-bottom: 50px;  <?php echo $style; ?>">
                                <div class="col-lg-12">
                                    <button id="btn_permissions_<?php echo $role_id; ?>" class="btn btn-primary <?php echo ($role_id==1 || $role_id==2?'disabled':''); ?>  ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l" style="text-transform: none;"><i class="fa fa-check-circle"></i><span class=""></span> Save Permissions</button>
                                </div>
                            </div>

                        </div> <!-- end preview-->
                    </div> <!-- end tab-content-->
                </div>


            </td>
        </tr>
        </tbody>

    </table>
</center>

<script>
    $("#checkAll").click(function () {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });
</script>









