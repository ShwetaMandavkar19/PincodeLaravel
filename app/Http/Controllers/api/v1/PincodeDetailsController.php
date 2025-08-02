<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modules\V1\Pincode\Bo\DetailsBo;
use App\Modules\V1\Pincode\Services\DetailsService;
use App\Request\V1\get\DetailsRequest;


class PincodeDetailsController extends Controller
{
    public function get(DetailsRequest $request)
    {
        $detailsBo = app(DetailsBo::class);

        $detailsBo->setPincode($request->pincode);
        $detailsBo->setCountryName($request->country);
    
        $detailsService = app(DetailsService::class);
        $result = $detailsService->fetchDetails($detailsBo);
        return response()->json($result);
    }
}
