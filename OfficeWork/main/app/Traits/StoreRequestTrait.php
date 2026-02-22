<?php
namespace App\Traits;
use App\Enums\CheckinStatusEnum;
use App\Facades\Helper;
use App\Http\Requests\StoreWorkRequestRequest;
use App\Http\Services\Database\AppointmentService;
use App\Http\Services\Database\CheckinService;
use App\Http\Services\Database\CheckoutService;
use App\Http\Services\Database\CustomerService;
use App\Http\Services\Database\FaultItemService;
use App\Http\Services\Database\NoteService;
use App\Http\Services\Database\TicketService;
use App\Http\Services\Database\TicketTeamService;
use App\Http\Services\Database\WorkRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

trait  StoreRequestTrait {


    /**
     * @param StoreWorkRequestRequest $request
     * @return JsonResponse|null
     */
    public function store(StoreWorkRequestRequest $request): ?JsonResponse
    {
        return WorkRequestService::build()->store($request);
    }
}
