<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promos;
use App\Models\Duration;
use App\Models\ListsOfPrivileges;
use App\Models\ListsOfPrivilegesImage;
use App\Models\TypeOfPrivilege;
use App\Models\AccessRight;
use App\Models\CardPoints;
use App\Models\Roles;
use App\Models\Logs;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Helper\MyHelper;

class MembershipCardController extends Controller
{
    
    public function index()
    {
        $this->params['script'] = '<script src="assets/scripts/membershipcards.event.handlers.js?ver=1.0.0"></script>';

        $this->params['cards'] = Promos::active()
                                    ->with('duration:id,duration') 
                                    ->orderBy('id', 'ASC')
                                    ->get(['id', 'promo_code', 'promo_amount', 'promo_image', 'is_status', 'duration_id']);

        $this->params['durations'] = Duration::active()
                                        ->orderBy('id', 'ASC')
                                        ->get(['id', 'duration']);


        $this->params['roles'] = Roles::select('id', 'name', 'organization', 'is_received_notif', 'role_photo')
                                        ->where('is_active', true)
                                        ->where('is_deleted', false)
                                        ->orderBy('id', 'asc')
                                        ->get();
        
        //LOGS
        MyHelper::log_activity('viewed membership cards', 'Membership Cards Panel');

        return view('pages.membershipcards',$this->params);
    }

    public function show()
    {
        
        $cards = Promos::active()
                    ->whereHas('cardpoints', function ($query) {
                        $query->where('description', 'Employee');
                    })
                    ->with([
                        'duration:id,duration',
                        'cardpoints' => function ($query) {
                            $query->select('id', 'promo_id', 'description', 'points', 'amount')
                                  ->where('description', 'Employee'); 
                        }
                    ])
                    ->orderBy('id', 'ASC')
                    ->get([
                        'id',
                        'promo_code',
                        'promo_amount',
                        'promo_image',
                        'is_status',
                        'duration_id'
                    ]);


        ?>
        <?php foreach($cards->sortByDesc('promo_amount') as $card){ ?> 
        <div class="col-sm-6 col-xl-2 mb-3">
            <div class="card mb-0 h-100">
                <div class="card-body">
                    <div class="dropdown float-end">
                        <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="mdi mdi-dots-horizontal"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">

                            <!-- item-->
                            <a href="javascript:void(0);" data-id="<?php echo $card->id; ?>" class="dropdown-item view_info"><i class="mdi mdi-eye me-1"></i> View Privileges</a>
                            <!-- item-->
                            <a href="javascript:void(0);" data-id="<?php echo $card->id; ?>" class="dropdown-item edit_info"><i class="mdi mdi-square-edit-outline me-1"></i> Edit</a>
                            <!-- item-->
                            <hr class="dropdown-divider">
                            <a href="javascript:void(0);" data-id="<?php echo $card->id; ?>" class="dropdown-item text-danger remove_info"><i class="mdi mdi-trash-can-outline me-1"></i> Detele</a>
                        </div>
                    </div>
                    <?php 
                        if(!empty($card->cardpoints[0]->points)){

                            $str = $card->cardpoints[0]->points > 1 ? 'points' : 'point';
                            $pts = "(".$this->formatPoints($card->cardpoints[0]->points)." ".$str.")";
                        }else{
                            $pts = '';
                        }


                    ?>
                    <h4 class="header-title"><?php echo $card->promo_code; ?> <span style="font-size: 10px;"><?php echo $pts; ?></span></h4>
                    <div class="d-flex justify-content-center">
                        <img src="<?php echo $card->promo_image; ?>" alt="SGH Image" style="height: 210px; width: 160px;">
                    </div>

                    <div class="d-flex align-items-center mt-4">
                        <div class="flex-shrink-0">
                            <h5 class="font-13 text-muted my-0"> ₱ <?php echo number_format($card->promo_amount,2); ?></h5>
                        </div>
                        <div class="flex-grow-1 ms-2"></div>
                        <div class="text-end multi-user">
                            <?php if($card->is_status == true){ ?> 
                            <span class="badge bg-success">Active</span>
                            <?php }else{ ?>
                            <span class="badge bg-danger">Inactive</span>
                            <?php } ?>
                        </div>
                    </div>


                </div> <!-- end card-body -->
            </div> <!-- end card -->
        </div> <!-- end col -->
        <?php } ?>
        <div class="col-sm-6 col-xl-2 mb-3">
            <div class="card mb-0 h-100">
                <div class="card-body">
                    <div class="border-dashed border-2 border h-100 w-100 rounded d-flex align-items-center justify-content-center">
                        <a href="javascript:void(0);" class="text-center text-muted p-2" id="btn_add">
                            <i class="mdi mdi-plus h3 my-0"></i>
                            <h4 class="font-16 mt-1 mb-0 d-block">Add New Card</h4>
                        </a>
                    </div>
                </div> <!-- end card-body -->
            </div> <!-- end card -->
        </div> <!-- end col -->
        <?php

    }


    public function formatPoints($value): string
    {
        return rtrim(rtrim($value, '0'), '.');
    }

    public function create(Request $request, Promos $promo){

        $request->validate([
            'promo_code' => [
                'required',
                'string',
                Rule::unique('promos', 'promo_code')
                    ->where(fn ($q) => $q->where('is_active', true)
                                 ->where('is_deleted', false)),
            ],
            'promo_amount' => 'required',
            'is_status' => 'required',
            'duration_id' => 'required'
        ],[
            'promo_code.required' => 'The card name is required.',
            'promo_amount.required' => 'The amount is required.',
            'is_status.required' => 'The status is required.',
            'duration_id.required' => 'The duration is required.',
        ]);

        DB::beginTransaction();

        try {
            
            // Save the record
            $promo->promo_code = $request->promo_code;
            $promo->promo_amount = $request->promo_amount;
            $promo->is_status = $request->is_status;
            $promo->promo_image = $request->promo_image;
            $promo->duration_id = $request->duration_id;
            $promo->save();

            $items_description = $request->items_description;
            $items_points = $request->items_points;
            $items_amount = $request->items_amount;

            // Loop through cardpoints
            foreach ($items_description as $index => $val) {
                CardPoints::create([
                    'promo_id'    => $promo->id,
                    'description' => $items_description[$index],
                    'points'      => $items_points[$index] ?? 0,
                    'amount'      => $items_amount[$index] ?? 0,
                ]);
            }

            //LOGS
            MyHelper::log_activity('added a new membership card', 'Membership Card : '.$request->promo_code);

            DB::commit();
            return ['stat' => 'success', 'msg' => 'The promo has been successfully created!'];

        } catch (\Exception $e) {
            DB::rollBack();
            return ['stat' => 'error', 'msg' => 'Failed to create member. '.$e->getMessage()];
        }

        // Return as JSON
        return response()->json($response);

    }

    public function edit(Request $request){

        $response['data'] = Promos::active()
                                ->with('duration:id,duration')
                                ->with('cardpoints:id,promo_id,description,points,amount') 
                                ->where('id', $request->promo_id)
                                ->first([
                                    'id',
                                    'promo_code',
                                    'promo_amount',
                                    'promo_image',
                                    'is_status',
                                    'duration_id'
                                ]);



        return response()->json($response);

    }

    public function update(Request $request, Promos $promo){

        $request->validate([
            'promo_code' => [
                'required',
                'string',
                Rule::unique('promos', 'promo_code')
                    ->ignore($request->promo_id, 'id') 
                    ->where(fn ($q) => $q->where('is_active', true)
                                 ->where('is_deleted', false)),
            ],
            'promo_amount' => 'required',
            'is_status' => 'required',
            'duration_id' => 'required'
        ],[
            'promo_code.required' => 'The card name is required.',
            'promo_amount.required' => 'The amount is required.',
            'is_status.required' => 'The status is required.',
            'duration_id.required' => 'The duration is required.',
        ]);

        DB::beginTransaction();

        try {
            
            //Update the record
            $update = [
                'promo_code' => $request->promo_code,
                'promo_amount' => $request->promo_amount,
                'is_status' => $request->is_status,
                'promo_image' => $request->promo_image,
                'duration_id' => $request->duration_id,
            ];

            $promo::where('id', $request->promo_id)->update($update);


            $items_id = $request->items_id;
            $items_description = $request->items_description;
            $items_points = $request->items_points;
            $items_amount = $request->items_amount;

            // Loop through cardpoints
            foreach ($items_description as $index => $val) {
                // Update existing
                CardPoints::where('id', $items_id[$index])
                    ->update([
                        'description' => $items_description[$index],
                        'points'      => $items_points[$index] ?? 0,
                        'amount'      => $items_amount[$index] ?? 0,
                    ]);
            }

            //LOGS
            MyHelper::log_activity('updated a membership card', 'Membership Card : '.$request->promo_code);

            DB::commit();

            return ['stat' => 'success', 'msg' => 'The card has been successfully updated!'];

        } catch (\Exception $e) {
            DB::rollBack();
            return ['stat' => 'error', 'msg' => 'Failed to create card. '.$e->getMessage()];
        }

    }



    public function destroy(Request $request, Promos $promo)
    {

        $update = [
            'is_deleted' => true 
        ];

        $promo::where('id', $request->promo_id)->update($update);

        // check if file exists then delete
        /*if ($promo->promo_image && File::exists(public_path($promo->promo_image))) {
            File::delete(public_path($promo->promo_image));
        }*/

        //LOGS
        $promoInfo = Promos::where('id', $request->promo_id)->first();

        MyHelper::log_activity('removed a membership card', 'Membership Card : '.$promoInfo->promo_code);

        return response()->json([
            'title' => 'Deleted!',
            'stat'  => 'success',
            'msg'   => 'The promo has been successfully deleted!.'
        ]);
 
    }




    public function upload(Request $request)
    {
        $allowed = ['png', 'jpg', 'jpeg', 'bmp'];
        $directory = 'assets/images/promos/';

        if ($request->hasFile('file_upload_photo')) {
            $files = $request->file('file_upload_photo');

            foreach ($files as $file) {
                $extension = strtolower($file->getClientOriginalExtension());

                // validate extension
                if (!in_array($extension, $allowed)) {
                    return response()->json([
                        'title' => 'Error!',
                        'stat'  => 'error',
                        'msg'   => 'Invalid file type.'
                    ], 400);
                }

                // generate unique name
                $serverFileName = uniqid() . '.' . $extension;

                // move file into /public/assets/images/promos/
                $file->move(public_path($directory), $serverFileName);

                $filePath = $directory . $serverFileName;

                return response()->json([
                    'title' => 'Success!',
                    'stat'  => 'success',
                    'msg'   => 'Image successfully uploaded.',
                    'path'  => $filePath
                ]);
            }
        }

        return response()->json([
            'title' => 'Error!',
            'stat'  => 'error',
            'msg'   => 'No image uploaded.'
        ], 400);
    }


    public function get_card_desc(ListsOfPrivileges $lop, Request $request)
    {
        $promo_id = $request->promo_id;

        if (ListsOfPrivileges::where('promo_id', $promo_id)->exists()) {
            // promo_id exists
            $data['details'] = ListsOfPrivileges::with([
                                            'promo',
                                            'typeOfPrivilege',
                                            'coverImage',
                                            'access.role' 
                                        ])
                                        ->where('is_active', true)
                                        ->where('is_deleted', false)
                                        ->whereHas('promo', fn($q) => $q->where('is_active', true)->where('is_deleted', false))
                                        ->where('promo_id', $promo_id)
                                        ->orderBy('top_id','asc')
                                        ->get([
                                            'id',
                                            'promo_id',
                                            'top_id',
                                            'privilege_name',
                                            'partner_id',
                                            'lop_description',
                                            'is_once_used',
                                            'number_of_usage'
                                        ]);
        } else {

            // promo_id does not exist
            $data['details'] = TypeOfPrivilege::with(['promo' => function($q) {
                                        $q->where('is_active', true)
                                          ->where('is_deleted', false);
                                    }])
                                    ->where('is_active', true)
                                    ->where('is_deleted', false)
                                    ->whereHas('promo', function ($q) use ($request) {
                                        $q->where('is_active', true)
                                          ->where('is_deleted', false)
                                          ->when(!empty($request->promo_id), function ($query) use ($request) {
                                              $query->where('id', $request->promo_id);
                                          });
                                    })
                                    ->orderBy('id', 'ASC')
                                    ->get([
                                        'id',
                                        'type_of_privilege',
                                        'type_of_privilege_image',
                                        'type_of_privilege_desc',
                                        'promo_id'
                                    ]);
                                    
        }

        //LOGS
        $promoInfo = Promos::where('id', $request->promo_id)->first();

        MyHelper::log_activity('view a membership card description', 'Membership Card : '.$promoInfo->promo_code);

        return view('preview.carddesc', $data); 
    }



    public function upload_privilege_images(Request $request)
    {
        $allowed = ['png', 'jpg', 'jpeg', 'bmp', 'gif'];
        $directory = 'assets/images/privileges/';
        $responseHtml = '';

        if ($request->hasFile('file_upload_privilege_image')) {
            $x = 0;

            foreach ($request->file('file_upload_privilege_image') as $file) {
                $x++;

                $extension = strtolower($file->getClientOriginalExtension());

                // validate extension
                if (!in_array($extension, $allowed)) {
                    return response()->json([
                        'stat' => 'error',
                        'title' => 'Invalid!',
                        'msg' => 'Image is invalid. Please select a valid photo!',
                    ]);
                }

                // generate unique name
                $serverFileName = uniqid('', true) . '.' . $extension;
                $filePath = $directory . $serverFileName;

                // move file
                $file->move(public_path($directory), $serverFileName);

                // build HTML (like PHP version)
                $responseHtml .= '
                    <tr>
                        <td style="padding-bottom:10px;">
                            <img class="privilege_img" style="height:150px;width:180px;" src="' . $filePath . '">
                        </td>
                        <td style="padding-bottom:10px;">
                            <input style="margin-left:10px;" type="radio" class="rdo_cover" 
                                   id="xrdo_' . $x . '" name="cover_image" ' . ($x == 1 ? 'checked' : '') . '> Cover Image
                        </td>
                        <td style="padding-bottom:10px;">
                            <button type="button" style="margin-left:70px;" id="btn_remove_photo" 
                                class="btn btn-default ladda-button btn_remove_photox" 
                                data-style="expand-left" data-spinner-color="white" data-size="l">
                                Remove Photo
                            </button>
                        </td>
                    </tr>
                ';
            }

            return response($responseHtml, 200)->header('Content-Type', 'text/html');
        }

        return response()->json([
            'stat' => 'error',
            'title' => 'No file!',
            'msg' => 'No file uploaded!',
        ]);
    }

    public function getImages(Request $request)
    {
        $records = ListsOfPrivilegesImage::select(
                        'id',
                        'promo_id',
                        'top_id',
                        'lop_id',
                        'is_cover_photo',
                        'privilege_photo'
                    )
                    ->where('lop_id', $request->privilege_id)
                    ->orderBy('id', 'asc')
                    ->get();

        $x = 0;
        $html = '';

        foreach ($records as $qwer) {
            $x++;
            $chk = $qwer->is_cover_photo ? 'checked' : '';

            if ($qwer->privilege_photo != '') {
                $html .= '
                    <tr>
                        <td style="padding-bottom:10px;">
                            <img class="privilege_img" style="height:150px;width:180px;" src="' . $qwer->privilege_photo . '">
                        </td>
                        <td style="padding-bottom:10px;">
                            <input style="margin-left:10px;" type="radio" class="rdo_cover" id="xrdo_' . $x . '" ' . $chk . ' name="cover_image"> Cover Image
                        </td>
                        <td style="padding-bottom:10px;">
                            <button type="button" style="margin-left:70px;" id="btn_remove_photo" 
                                class="btn btn-default ladda-button btn_remove_photox asdfsss" 
                                data-style="expand-left" data-spinner-color="white" data-size="l">
                                Remove Photo
                            </button>
                        </td>
                    </tr>
                ';
            }
        }

        return response($html, 200)->header('Content-Type', 'text/html');
    }


    public function create_privilege(Request $request, ListsOfPrivileges $lop)
    {

        DB::beginTransaction();

        try {

            $image = new ListsOfPrivilegesImage;
            $access = new AccessRight;

            // assign fields
            $lop->promo_id = $request->promo_id;
            $lop->top_id = $request->top_id;
            $lop->privilege_name = $request->privilege_name;
            $lop->is_once_used = $request->is_once_used;

            // set number_of_usage based on is_once_used
            switch ($request->is_once_used) {
                case '1':
                case '4':
                case '5':
                    $lop->number_of_usage = 1;
                    break;
                case '2':
                case '6':
                    $lop->number_of_usage = 0;
                    break;
                case '3':
                    $lop->number_of_usage = $request->number_of_usage ?? 0;
                    break;
                default:
                    $lop->number_of_usage = 0;
                    break;
            }

            $lop->lop_description = $request->lop_description;
            $lop->save();

            // insert access rights
            if ($request->filled('access_id')) {
                foreach ($request->access_id as $aid) {
                    $access->create([
                        'lop_id'  => $lop->id,
                        'role_id' => $aid
                    ]);
                }
            }

            // insert privilege images
            if ($request->filled('items_images')) {
                $imgs   = explode(',', $request->items_images);
                $covers = explode(',', $request->items_cover);

                foreach ($imgs as $i => $img) {
                    $image->create([
                        'promo_id'        => $request->promo_id,
                        'top_id'          => $request->top_id,
                        'lop_id'          => $lop->id,
                        'is_cover_photo'  => ($covers[$i] ?? 'false') === 'true',
                        'privilege_photo' => $img,
                    ]);
                }
            }

            //LOGS
            MyHelper::log_activity('added a membership privilege', 'Description : <br>'.$request->lop_description);

            DB::commit();

            return [
                'stat' => 'success', 
                'msg' => 'The privilege was successfully created.',
                'row_added' => ListsOfPrivileges::where('id', $lop->id)->first(),
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return ['stat' => 'error', 'msg' => 'Failed to create privilege. '.$e->getMessage()];
        }


    }

    public function edit_privilege(Request $request){

        $response['data'] = ListsOfPrivileges::where('id', $request->privilege_id)->first();

        return $response;

    }

    public function update_privilege(Request $request, ListsOfPrivileges $lop)
    {
        DB::beginTransaction();

        try {
            //Handle number_of_usage logic
            $lop_number_of_usage = match ($request->is_once_used) {
                '1', '4', '5' => 1,
                '2' => 0,
                '3' => $request->number_of_usage,
                default => 0,
            };

            //Update main LOP record
            Listsofprivileges::where('id', $request->privilege_id)->update([
                'promo_id'        => $request->promo_id,
                'top_id'          => $request->top_id,
                'privilege_name'  => $request->privilege_name,
                'is_once_used'    => $request->is_once_used,
                'number_of_usage' => $lop_number_of_usage,
                'lop_description' => $request->lop_description,
            ]);


            //Refresh Access Rights
            AccessRight::where('lop_id', $request->privilege_id)->delete();

            if ($request->filled('access_id')) {
                foreach ($request->access_id as $aid) {
                    AccessRight::create([
                        'lop_id'  => $request->privilege_id,
                        'role_id' => $aid,
                    ]);
                }
            }

            //Refresh Images
            ListsOfPrivilegesImage::where('lop_id', $request->privilege_id)->delete();

            $imgs   = explode(",", $request->items_images ?? '');
            $covers = explode(",", $request->items_cover ?? '');

            foreach ($imgs as $i => $img) {
                if (!empty($img)) {
                    ListsOfPrivilegesImage::create([
                        'promo_id'        => $request->promo_id,
                        'top_id'          => $request->top_id,
                        'lop_id'          => $request->privilege_id,
                        'is_cover_photo'  => ($covers[$i] ?? 'false') === 'true',
                        'privilege_photo' => $img,
                    ]);
                }
            }

            //LOGS
            MyHelper::log_activity('updated a membership privilege', 'Description : <br>'.$request->lop_description);


            DB::commit();


            return [
                'stat' => 'success', 
                'msg' => 'The privilege was successfully updated.',
                'row_updated' => ListsOfPrivileges::where('id', $request->privilege_id)->first(),
            ];

        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'stat'  => 'error',
                'title' => 'Update Failed!',
                'msg'   => $e->getMessage(),
            ];
        }
    }

    public function destroy_privilege(Request $request, ListsOfPrivileges $lop){

        $update = [
            'is_deleted' => true 
        ];

        $lop::where('id', $request->privilege_id)->update($update);

        $response['stat']        = 'success';
        $response['msg']         = 'The privilege was successfully deleted!';

        //LOGS
        $card = Listsofprivileges::where('id', $request->privilege_id)->first();

        MyHelper::log_activity('removed a membership privilege', 'Description : <br>'.$card->lop_description);

        return $response;

    }
    
    public function selected_access(Request $request){

        $response['data'] = AccessRight::select(
                'access_rights.lop_id',
                'access_rights.role_id',
                'roles.name'
            )
            ->join('roles', 'access_rights.role_id', '=', 'roles.id')
            ->where('access_rights.lop_id', $request->privilege_id)
            ->orderBy('access_rights.id', 'asc')
            ->get();

            return $response;

    }

    public function get_roles_not_in_selected(Request $request){

        $privilege_id = $request->privilege_id;

        $response['data'] = Roles::select('id', 'name')
                                    ->whereNotIn('id', function($query) use ($privilege_id) {
                                        $query->select('role_id')
                                              ->from('access_rights')
                                              ->where('lop_id', $privilege_id);
                                    })
                                    ->get();

        return $response;
    }













}
