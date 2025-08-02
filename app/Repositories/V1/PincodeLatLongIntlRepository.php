<?php 

namespace App\Repositories\V1;

use Illuminate\Support\Collection;

interface PincodeLatLongIntlRepository
{
    public function findByPincodeAndCountryName(string $pincode , string $countryName): ?Collection;
}

