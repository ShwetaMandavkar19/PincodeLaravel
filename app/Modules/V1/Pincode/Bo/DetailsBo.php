<?php 

namespace App\Modules\V1\Pincode\Bo;

class DetailsBo
{
    private ?string $pincode = null;

    private ?string $countryName = null;

    private ?string $city = null;

    private ?string $state = null;

    private ?int $countryId = 0;

    private ?string $countryCode = null;

    private ?string $ItlStateCode = null;


    public function toArray() : array
    {
        $fields = [];

        if (isset($this->pincode)) {
            $fields['pincode'] = $this->pincode;
        }

        if (isset($this->countryName)) {
            $fields['country'] = $this->countryName;
        }

        if (isset($this->city)) {
            $fields['city'] = $this->city;
        }

        if (isset($this->state)) {
            $fields['state'] = $this->state;
        }

        if (isset($this->countryId)) {
            $fields['country_id'] = $this->countryId;
        }

        if (isset($this->countryCode)) {
            $fields['country_code'] = $this->countryCode;
        }

        if (isset($this->ItlStateCode)) {
            $fields['itl_state_code'] = $this->ItlStateCode;
        }
    }

    /**
     * Get the value of pincode
     */
    public function getPincode()
    {
        return $this->pincode;
    }

    /**
     * Set the value of pincode
     *
     * @return self
     */
    public function setPincode($pincode)
    {
        $this->pincode = $pincode;

        return $this;
    }

    /**
     * Get the value of countryName
     */
    public function getCountryName()
    {
        return $this->countryName;
    }

    /**
     * Set the value of countryName
     *
     * @return self
     */
    public function setCountryName($countryName)
    {
        $this->countryName = $countryName;

        return $this;
    }


     /**
     * Get the value of city
     */
    public function getCity()
    {
        return $this->city;
    }

    /**
     * Set the value of city
     *
     * @return self
     */
    public function setCity($city)
    {
        $this->city = $city;

        return $this;
    }

    /**
     * Get the value of state
     */
    public function getState()
    {
        return $this->state;
    }

    /**
     * Set the value of state
     *
     * @return self
     */
    public function setState($state)
    {
        $this->state = $state;

        return $this;
    }


     /**
     * Get the value of countryId
     */
    public function getCountryId()
    {
        return $this->countryId;
    }

    /**
     * Set the value of countryId
     *
     * @return self
     */
    public function setCountryId($countryId)
    {
        $this->countryId = $countryId;

        return $this;
    }

    /**
     * Get the value of countryCode
     */
    public function getCountryCode()
    {
        return $this->countryCode;
    }

    /**
     * Set the value of state
     *
     * @return self
     */
    public function setCountryCode($countryCode)
    {
        $this->countryCode = $countryCode;

        return $this;
    }


     /**
     * Get the value of ItlStateCode
     */
    public function getItlStateCode()
    {
        return $this->ItlStateCode;
    }

    /**
     * Set the value of ItlStateCode
     *
     * @return self
     */
    public function setItlStateCode($ItlStateCode)
    {
        $this->ItlStateCode = $ItlStateCode;

        return $this;
    }







}



