<?php 

namespace App\Modules\V1\Pincode\Services;

use App\Modules\V1\Pincode\Bo\DetailsBo;
use Illuminate\Support\Collection;
use App\Repositories\V1\PincodeLatLongIntlRepository;
use App\Repositories\V1\PincodeLatLongIntlApiRepository;
use App\Exceptions\PincodeNotFoundException;


class DetailsService
{
    protected PincodeLatLongIntlRepository $pincodeLatLongIntlRepository;
    protected PincodeLatLongIntlApiRepository $pincodeLatLongIntlApiRepository;
    protected DetailsBo $detailsBo;
    protected $locationRecords;
    protected $locationRecordsApi;

  
    public function __construct(
        PincodeLatLongIntlRepository $pincodeLatLongIntlRepository,
        PincodeLatLongIntlApiRepository $pincodeLatLongIntlApiRepository,
    ) {
         $this->pincodeLatLongIntlRepository = $pincodeLatLongIntlRepository;
         $this->pincodeLatLongIntlApiRepository = $pincodeLatLongIntlApiRepository;
    }

    public function fetchDetails(DetailsBo $detailsBo): ?Collection
    {
        try {
            $this->detailsBo = $detailsBo;
        
            $datainitialized = $this->populatePincodeData(); 

            if(!$datainitialized)
            {
               throw new \Exception();
            }

            return $this->formatData();
        } 
        catch(\Exception $e){
            throw PincodeNotFoundException::withMessage();
        }
    }
     
    public function populatePincodeData(): bool
    {  
        $this->locationRecords =  $this->pincodeLatLongIntl();
         return !$this->locationRecords->isEmpty() ? true
               : !($this->locationRecordsApi = $this->pincodeLatLongIntlApi())->isEmpty();
    }

    public function pincodeLatLongIntl(): ?Collection
    {
         return $this->pincodeLatLongIntlRepository->findByPincodeAndCountryName($this->detailsBo->getPincode(), $this->detailsBo->getCountryName())->collect();
    }

    public function pincodeLatLongIntlApi(): ?Collection
    {
        return $this->pincodeLatLongIntlApiRepository->findByPincodeAndCountryNameApi($this->detailsBo->getPincode(), $this->detailsBo->getCountryName())->collect();
    }

    private function formatData(): Collection
    {
        $record = $this->locationRecords->first()  
                  ?? $this->locationRecordsApi->first();
   
        return collect([
                'pincode'        => $record->pincode,
                'country'        => $record->country,
                'city'           => $record->city,
                'state'          => $record->state,
                'country_id'     => $record->country_id,
                'country_code'   => $record->country_code,
                'itl_state_code' => $record->itl_state_code,
        ])->filter();
    }
}


