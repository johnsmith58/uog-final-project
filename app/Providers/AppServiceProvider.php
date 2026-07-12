<?php

namespace App\Providers;

use App\Http\Interfaces\Repositories\Admin\AdminRepositoryInterface;
use App\Http\Services\Fcm\FcmService;
use Illuminate\Support\ServiceProvider;
use App\Http\Services\API\BookingService;
use App\Http\Services\Plato\PlatoService;
use App\Http\Services\Admin\ServiceService;
use App\Http\Services\Twilio\TwilioService;
use App\Http\Repositories\API\BookingRepository;

use App\Http\Services\Admin\PractitionerService;
use App\Http\Repositories\Admin\ServiceRepository;

use App\Http\Repositories\API\NotificationRepository;

use App\Http\Services\Admin\ConsultationMethodService;
use App\Http\Repositories\Admin\PractitionerRepository;

use App\Http\Interfaces\Services\Fcm\FcmServiceInterface;

use App\Http\Interfaces\Services\API\BookingServiceInterface;
use App\Http\Interfaces\Services\Plato\PlatoServiceInterface;

use App\Http\Repositories\Admin\ConsultationMethodRepository;
use App\Http\Interfaces\Services\Admin\ServiceServiceInterface;

use App\Http\Interfaces\Services\Twilio\TwilioServiceInterface;
use App\Http\Services\Admin\BookingService as AdminBookingService;

use App\Http\Interfaces\Repositories\API\BookingRepositoryInterface;
use App\Http\Interfaces\Services\Admin\PractitionerServiceInterface;

use App\Http\Interfaces\Repositories\Admin\ServiceRepositoryInterface;

use App\Http\Interfaces\Repositories\API\NotificationRepositoryInterface;
use App\Http\Interfaces\Services\Admin\ConsultationMethodServiceInterface;
use App\Http\Interfaces\Repositories\Admin\PractitionerRepositoryInterface;
use App\Http\Repositories\Admin\BookingRepository as AdminBookingRepository;
use App\Http\Interfaces\Repositories\Admin\ConsultationMethodRepositoryInterface;
use App\Http\Interfaces\Services\Admin\BookingServiceInterface as AdminBookingServiceInterface;
use App\Http\Interfaces\Repositories\Admin\BookingRepositoryInterface as AdminBookingRepositoryInterface;
use App\Http\Interfaces\Repositories\Admin\InvoiceRepositoryInterface;
use App\Http\Interfaces\Repositories\Admin\OnlineAppointmentBookingReopositoryInterface;
use App\Http\Interfaces\Repositories\Admin\PatientDefaultFolderRepositoryInterface;
use App\Http\Interfaces\Repositories\Admin\RoleRepositoryInterface;
use App\Http\Interfaces\Repositories\API\PatientMemberRepositoryInterface;
use App\Http\Interfaces\Services\Admin\AdminServiceInterface;
use App\Http\Interfaces\Services\Admin\InvoiceServiceInterface;
use App\Http\Interfaces\Services\Admin\OnlineAppointmentBookingServiceInterface;
use App\Http\Interfaces\Services\Admin\PatientDefaultFolderServiceInterface;
use App\Http\Interfaces\Services\Admin\RoleServiceInterface;
use App\Http\Interfaces\Services\API\PatientMemberServiceInterface;
use App\Http\Repositories\Admin\AdminRepository;
use App\Http\Repositories\Admin\InvoiceRepository;
use App\Http\Repositories\Admin\OnlineAppointmentBookingRepository;
use App\Http\Repositories\Admin\PatientDefaultFolderRepository;
use App\Http\Repositories\Admin\RoleRepository;
use App\Http\Repositories\API\PatientMemberRepository;
use App\Http\Services\Admin\AdminService;
use App\Http\Services\Admin\InvoiceService;
use App\Http\Services\Admin\OnlineAppointmentBookingService;
use App\Http\Services\Admin\PatientDefaultFolderService;
use App\Http\Services\Admin\RoleService;
use App\Http\Services\API\PatientMemberService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(RoleServiceInterface::class, RoleService::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);

        $this->app->bind(AdminServiceInterface::class, AdminService::class);
        $this->app->bind(AdminRepositoryInterface::class, AdminRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if(env("APP_ENV") != 'local')
        {
            \URL::forceScheme('https');
        }
    }
}
