<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\V1\PincodeLatLongIntlRepository;
use App\Repositories\Mysql\V1\PincodeLatLongIntlRepositoryImpl;
use App\Repositories\V1\PincodeLatLongIntlApiRepository;
use App\Repositories\Mysql\V1\PincodeLatLongIntlApiRepositoryImpl;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
       $this->app->bind(PincodeLatLongIntlRepository::class, PincodeLatLongIntlRepositoryImpl::class);
       $this->app->bind(PincodeLatLongIntlApiRepository::class, PincodeLatLongIntlApiRepositoryImpl::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
