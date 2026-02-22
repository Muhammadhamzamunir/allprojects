<?php

namespace App\Traits;

use App\Http\Services\Database\BusinessBranchService;
use App\Http\Services\Database\BusinessService;
use App\Http\Services\Database\BusinessSettingService;
use App\Jobs\SetupTenantJob;
use App\Models\Admin\Log;
use App\Models\Admin\User;
use App\Models\Api\Lead;
use App\Models\Tenant;
use Illuminate\Foundation\Auth\RedirectsUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Stancl\Tenancy\Exceptions\TenantCouldNotBeIdentifiedById;

Trait RegisterUsers
{
    use RedirectsUsers, VerifyReCaptcha;

    /**
     * @return RedirectResponse
     */
    public function showRegistrationForm(): RedirectResponse
    {
        return redirect()->route('demo');
    }

    public function register(Request $request)
    {
        $data = $this->validator($request->all())->validated();
//        if($request->has('recaptchaToken') && !$this->verifyCaptcha($request)){
//            return response()->json(['error' => 'reCAPTCHA validation failed'], 422);
//        }
        try {
            $lead = Lead::where('invitation_token', $data['invitation_token'])->first();

            throw_if(is_null($lead), \Exception::class, 'Invalid invitation token.');

            DB::beginTransaction();

            $business = BusinessService::build()->createBusiness($data);

            $lead->invitation_token = null;
            $lead->status = 'qualified';
            $lead->save();

            DB::commit();

            // Create tenant outside of transaction to avoid conflicts
            do {
                $applicationKey = Str::random(64);
            } while (Tenant::where('application_key', $applicationKey)->exists());

            $tenant = Tenant::create([
                'business_name' => $business->name,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'is_active' => true,
                'business_id' => $business->id,
                'application_key' => $applicationKey,
            ]);

            // Dispatch the setup job to handle database creation, migration, domain, and seeding
            // This runs asynchronously in the background, avoiding HTTP timeouts
            SetupTenantJob::dispatch($tenant->id, $data)
                ->onQueue('registrations')
                ->onConnection('database');

            return new JsonResponse([
                'message' => 'Registration initiated successfully. Your account will be ready shortly.',
                'data' => [
                    'domain' => $data['domain'] . '.' . config('app.domain'),
                    'status' => 'processing'
                ]
            ], 202);

        }catch (\Exception $e){
            // Only rollback if transaction is active
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            
            \Illuminate\Support\Facades\Log::error('Registration failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return new JsonResponse([
                'message' => 'Registration failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get the guard to be used during registration.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard();
    }

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(Request $request, $user)
    {
        //
    }
}
