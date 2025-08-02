<?php 

namespace App\Repositories\Mysql\V1;

use App\Repositories\V1\PincodeLatLongIntlRepository;
use Illuminate\Support\Collection;
use App\Models\PincodeLatLongIntl;

class PincodeLatLongIntlRepositoryImpl implements PincodeLatLongIntlRepository
{
    public function findByPincodeAndCountryName(string $pincode , string $countryName): ?Collection
    {
        return PincodeLatLongIntl::where('pincode', $pincode)
            ->where('country', $countryName)
            ->get();
    }
}