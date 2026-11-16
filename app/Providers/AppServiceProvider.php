<?php

namespace App\Providers;

use App\Interfaces\DokumenStorageInterface;
use App\Interfaces\PengajuanInterface;
use App\Interfaces\UserInterface;
use App\Repositories\UserRepository;
use App\Repositories\PengajuanRepository;
use App\Services\LocalDokumenStorage;
use Illuminate\Support\ServiceProvider;
use App\Interfaces\JurusanInterface;
use App\Interfaces\PerusahaanInterface;
use App\Repositories\JurusanRepository;
use App\Repositories\PerusahaanRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserInterface::class, UserRepository::class);
        $this->app->bind(PengajuanInterface::class, PengajuanRepository::class);
        $this->app->bind(DokumenStorageInterface::class, LocalDokumenStorage::class);
        $this->app->bind(JurusanInterface::class, JurusanRepository::class);
        $this->app->bind(PerusahaanInterface::class, PerusahaanRepository::class);
    }

    public function boot(): void
    {
        //
    }
}