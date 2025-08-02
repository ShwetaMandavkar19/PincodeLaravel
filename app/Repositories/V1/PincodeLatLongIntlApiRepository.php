<?php 

namespace App\Repositories\V1;

use Illuminate\Support\Collection;

interface PincodeLatLongIntlApiRepository
{
    public function findByPincodeAndCountryNameApi(string $pincode , string $countryName): ?Collection;
}

