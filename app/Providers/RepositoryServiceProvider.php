<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\YayasanRepositoryInterface;
use App\Repositories\Eloquent\YayasanRepository;
use App\Repositories\Contracts\SekolahRepositoryInterface;
use App\Repositories\Eloquent\SekolahRepository;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Contracts\KpiRepositoryInterface;
use App\Repositories\Eloquent\KpiRepository;
use App\Repositories\Contracts\PeriodeRepositoryInterface;
use App\Repositories\Eloquent\PeriodeRepository;
use App\Repositories\Contracts\PeerAssignmentRepositoryInterface;
use App\Repositories\Eloquent\PeerAssignmentRepository;
use App\Repositories\Contracts\PenilaianRepositoryInterface;
use App\Repositories\Eloquent\PenilaianRepository;
use App\Repositories\Contracts\DetailPenilaianRepositoryInterface;
use App\Repositories\Eloquent\DetailPenilaianRepository;
use App\Repositories\Contracts\HasilPenilaianRepositoryInterface;
use App\Repositories\Eloquent\HasilPenilaianRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(YayasanRepositoryInterface::class, YayasanRepository::class);
        $this->app->bind(SekolahRepositoryInterface::class, SekolahRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(KpiRepositoryInterface::class, KpiRepository::class);
        $this->app->bind(PeriodeRepositoryInterface::class, PeriodeRepository::class);
        $this->app->bind(PeerAssignmentRepositoryInterface::class, PeerAssignmentRepository::class);
        $this->app->bind(PenilaianRepositoryInterface::class, PenilaianRepository::class);
        $this->app->bind(DetailPenilaianRepositoryInterface::class, DetailPenilaianRepository::class);
        $this->app->bind(HasilPenilaianRepositoryInterface::class, HasilPenilaianRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function bootstrap(): void
    {
        //
    }
}
