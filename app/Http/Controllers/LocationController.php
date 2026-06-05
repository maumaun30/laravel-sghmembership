<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Province;
use App\Models\City;

class LocationController extends Controller{ 


    public function get_provinces(Request $request){

        $provinces = Province::where('country_id', $request->country_id)
                        ->orderBy('name', 'asc')
                        ->get(['id', 'country_id', 'name']);

        ?>
        <?php foreach($provinces as $p){ ?> 
            <option value="<?php echo $p->id; ?>"><?php echo $p->name; ?></option>
        <?php } ?>
        <?php

    }   

    public function get_cities(Request $request){

        $cities = City::where('state_id', $request->province_id)
                    ->orderBy('name', 'asc')
                    ->get(['id', 'state_id', 'name']);

        ?>
        <?php foreach($cities as $p){ ?> 
            <option value="<?php echo $p->id; ?>"><?php echo $p->name; ?></option>
        <?php } ?>
        <?php

    }


}