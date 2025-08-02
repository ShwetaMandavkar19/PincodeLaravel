<?php 

namespace App\Repositories\Mysql\V1;

use App\Repositories\V1\PincodeLatLongIntlApiRepository;
use Illuminate\Support\Collection;
use App\Models\PincodeLatLongIntlApi;

class PincodeLatLongIntlApiRepositoryImpl implements PincodeLatLongIntlApiRepository
{
    public function findByPincodeAndCountryNameApi(string $pincode , string $countryName): ?Collection
    {
        return PincodeLatLongIntlApi::where('pincode', $pincode)
            ->where('country', $countryName)
            ->get();
    }
}