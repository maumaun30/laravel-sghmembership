<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promos;
use App\Models\TypeOfPrivilege;
use Illuminate\Validation\Rule;

class PrivilegeTypeController extends Controller
{

    public function index()
    {
        $this->params['script'] = '<script src="assets/scripts/privilegetypes.event.handlers.js?ver=1.0.0"></script>';

        $this->params['cards'] = Promos::active()
                                        ->with('duration:id,duration')
                                        ->get(['id', 'promo_code', 'promo_amount', 'promo_image', 'is_status', 'duration_id']);

        return view('pages.privilegetypes',$this->params);
    }


    public function show(Request $request)
    {

        $response['data'] = TypeOfPrivilege::with(['promo' => function($q) {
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

        return $response;
    }

    public function get_types(Request $request)
    {

        $response['data'] = TypeOfPrivilege::select('id', 'type_of_privilege', 'type_of_privilege_image', 'type_of_privilege_desc')
                                    ->where('is_active', true)
                                    ->where('is_deleted', false)
                                    ->where('promo_id', $request->promo_id)
                                    ->orderBy('id', 'asc')
                                    ->get();

        return $response;
    }

    public function upload(Request $request)
    {
        $allowed = ['png', 'jpg', 'jpeg', 'bmp'];
        $directory = 'assets/images/types/';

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
                    'path'  => $filePath //asset($filePath) // return full URL for your <img src="">
                ]);
            }
        }

        return response()->json([
            'title' => 'Error!',
            'stat'  => 'error',
            'msg'   => 'No image uploaded.'
        ], 400);
    }


    public function create(Request $request, TypeOfPrivilege $top)
    {

        $request->validate([
            'type_of_privilege' => [
                'required',
                Rule::unique('types_of_privileges', 'type_of_privilege')
                    ->where(function ($query) use ($request) {
                        return $query->where('promo_id', $request->promo_id)
                            ->where(fn ($q) => $q->where('is_active', true)
                                 ->where('is_deleted', false)); 
                    }),
            ],
            'promo_id' => 'required'
        ],[
            'promo_id.required' => 'The card is required.',
            'type_of_privilege.required' => 'The privilege type is required.',
        ]);

        $top->promo_id = $request->promo_id;
        $top->type_of_privilege = $request->type_of_privilege;
        $top->type_of_privilege_image = $request->type_of_privilege_image;
        $top->type_of_privilege_desc = $request->type_of_privilege_desc;

        $top->save();

        $response['row_added'] = TypeOfPrivilege::with(['promo' => function($q) {
                                        $q->where('is_active', true)
                                          ->where('is_deleted', false);
                                    }])
                                    ->where('is_active', true)
                                    ->where('is_deleted', false)
                                    ->where('id', $top->id)
                                    ->whereHas('promo', function ($q) use ($request) {
                                        $q->where('is_active', true)
                                          ->where('is_deleted', false);
                                    })
                                    ->orderBy('id', 'ASC')
                                    ->first([
                                        'id',
                                        'type_of_privilege',
                                        'type_of_privilege_image',
                                        'type_of_privilege_desc',
                                        'promo_id'
                                    ]);

        $response['stat'] = 'success';
        $response['msg'] = 'The privilege type has been successfully created!';

        return $response;
    }

    public function update(Request $request, TypeOfPrivilege $top)
    {

        $request->validate([
            'type_of_privilege' => [
                'required',
                Rule::unique('types_of_privileges', 'type_of_privilege')
                    ->ignore($request->type_id, 'id')
                    ->where(function ($query) use ($request) {
                        return $query->where('promo_id', $request->promo_id)
                            ->where(fn ($q) => $q->where('is_active', true)
                                 ->where('is_deleted', false)); 
                    }),
            ],
            'promo_id' => 'required'
        ],[
            'promo_id.required' => 'The card is required.',
            'type_of_privilege.required' => 'The privilege type is required.',
        ]);

        $update = [
            'promo_id' => $request->promo_id,
            'type_of_privilege_image' => $request->type_of_privilege_image,
            'type_of_privilege' => $request->type_of_privilege,
            'type_of_privilege_desc' => $request->type_of_privilege_desc,
        ];

        $top::where('id', $request->type_id)->update($update);

        
        $response['row_updated'] = TypeOfPrivilege::with(['promo' => function($q) {
                                        $q->where('is_active', true)
                                          ->where('is_deleted', false);
                                    }])
                                    ->where('is_active', true)
                                    ->where('is_deleted', false)
                                    ->where('id', $request->type_id)
                                    ->whereHas('promo', function ($q) use ($request) {
                                        $q->where('is_active', true)
                                          ->where('is_deleted', false);
                                    })
                                    ->orderBy('id', 'ASC')
                                    ->first([
                                        'id',
                                        'type_of_privilege',
                                        'type_of_privilege_image',
                                        'type_of_privilege_desc',
                                        'promo_id'
                                    ]);

        $response['stat']        = 'success';
        $response['msg']         = 'The privilege type has been successfully updated!';

        return $response;
    }


    public function destroy(Request $request, TypeOfPrivilege $top)
    {
        
        $update = [
            'is_deleted' => true 
        ];

        $top::where('id', $request->type_id)->update($update);

        return response()->json([
            'title' => 'Deleted!',
            'stat'  => 'success',
            'msg'   => 'The privilege type has been successfully deleted!.'
        ]);
    }


}
