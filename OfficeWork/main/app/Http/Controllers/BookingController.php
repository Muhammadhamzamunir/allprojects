<?php

namespace App\Http\Controllers;

use App\Events\Api\NewNotification;
use App\Events\Api\WidgetNotification;
use App\Http\Services\Api\BookingService;
use App\Http\Services\Api\OrderTypeService;
use App\Http\Services\Api\StatusService;
use App\Http\Services\Database\CustomerService;
use App\Http\Services\Api\FaultItemService;
use App\Http\Services\Database\LeadService;
use App\Http\Services\Database\WorkOrderService;
use App\Models\Admin\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{

    public function __invoke(Request $request)
    {
        try{
           $data = $request->validate([
                // Type and basic fields
                'type' => 'required|string|in:Workorder,Estimate,Booking',
                'registry_id' => 'nullable|integer',
                'other_breadcrumbs' => 'nullable|array',
                'note' => 'nullable|string|max:1000',
                
                // Issues
                'issues' => 'nullable|array',
                'issues.*' => 'integer',
                
                // Dates and time
                'date' => 'nullable|date',
                'time' => 'nullable|string',
                'schedule_date' => 'sometimes|nullable|date',
                'booking_type' => 'sometimes|nullable|string|max:50',
                
                // Quote validation
                'quote' => 'nullable|array',
                
                // Customer validation
                'customer' => 'required|array',
                'customer.first_name' => 'required|string|max:255',
                'customer.last_name' => 'nullable|string|max:255',
                'customer.email' => 'required|string|email|email:rfc,dns|indisposable',
                'customer.phone' => 'nullable|string|max:20|phone:AUTO',
                'customer.address' => 'nullable|string|max:255',
                'customer.branch' => 'nullable|string|uuid',
                'customer.search' => 'nullable|string',
            ],[
                'type.required' => 'The booking type is required.',
                'type.in' => 'The booking type must be either Workorder, Estimate, or Booking.',
                'branch.required' => 'The branch is required.',
                'branch.uuid' => 'The branch must be a valid UUID.',
                'schedule_date.required' => 'The schedule date is required.',
                'schedule_date.date' => 'The schedule date must be a valid date.',
                'booking_type.required' => 'The booking type is required.',
                'customer.required' => 'Customer information is required.',
                'customer.first_name.required' => 'Customer first name is required.',
                'customer.email.required' => 'Customer email is required.',
                'customer.email.email' => 'Please provide a valid email address.',
                'customer.email.indisposable' => 'Please use a valid email address.',
                'customer.phone.phone' => 'Please enter a valid phone number.',
                'issues.array' => 'Issues must be an array.',
            ]);
            DB::transaction(function () use ($data) {
                $customerPayload = array_filter(
                    data_get($data, 'customer', []),
                    static fn ($value) => !is_null($value) && $value !== ''
                );
                $customer = CustomerService::query()->updateOrCreate(
                    [
                        'email' => data_get($data, 'customer.email'),
                    ],
                    $customerPayload
                );
                $client = $customer->client()->updateOrCreate(
                    [],
                    array_filter(['type' => 'customer'], static fn ($value) => !is_null($value) && $value !== '')
                );

                // $faultItem = FaultItemService::query()->create([
                //     'directories' => json_encode($request->input('device.directories'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                //     'task_type' => 'Other',
                //     'add_to_asset'=> false,
                //     'note' => $request->input('device.note'),
                //     'business_branch_id' => request()->branch,
                // ]);

                $leadStatus = StatusService::find('leads', 'new lead');

                $lead = LeadService::query()->create([
                    'source' => 'website',
                    'type' => data_get($data, 'type'),
                    'schedule_date' => Carbon::parse(data_get($data, 'schedule_date'))->format('Y-m-d H:i:s'),
                    'duration' => '0h:30m',
                    'note' => data_get($data, 'note'),
                    // 'fault_item_id' => $faultItem?->id,
                    'status_id' => $leadStatus->id,
                    'client_id' => $client->id,
                    'booking_type' => data_get($data, 'booking_type'),
                    'business_branch_id' => request()->branch,
                ]);

                if(data_get($data, 'type') === 'Estimate'){

    
                    $workorderStatus = StatusService::find('estimate', 'estimate - new');
                    $order_type = OrderTypeService::build()->where('name', 'Estimate')->first();

                    $workOrder = WorkOrderService::query()->create($data + [
                        'lead_id' => $lead->id,
                        'business_branch_id' => branch()->id,
                        'type' => data_get($data, 'type'),
                        'priority' => 'normal',
                        'order_type_id' => $order_type?->id,
                    ]);
        
        
                    $faultItem = FaultItemService::query()->create([
                        'asset_id' => null,
                        'status_id' => $workorderStatus?->id,
                        'employee_id' => User::firstOrFail()?->id,
                        'schedule_date' => Carbon::parse(data_get($data, 'schedule_date'))->format('Y-m-d H:i:s'),
                        'duration' => '0h:30m',
                        'registry_id' => data_get($data, 'registry_id'),
                        'dynamic_attributes' => [
                            'assets' => [
                                'Issues' => data_get($data, 'issues'),
                            ],
                            'order_details' => [],
                        ],
                        'work_order_id' => $workOrder->id,
                    ]);

            

                    $faultItem->quote()->create([
                        'business_branch_id' => request()->branch,
                    ]);

                    event(new WidgetNotification($workOrder, [
                        'title' => "New Request Quote/Estimate",
                        'content' => $customer->full_name. " requested a quote/estimate for <b>#{$workOrder->uid}</b>.",
                        'icon' => null,
                        'image' => null
                    ]));
                }else{
                
                    $booking = BookingService::build()->create([
                        'schedule_date' => Carbon::parse(data_get($data, 'schedule_date'))->format('Y-m-d H:i:s'),
                        'duration' => '0h:30m',
                        'booking_type' => data_get($data, 'booking_type'),
                        'lead_id' =>  $lead->id,
                        'employee_id' => User::firstOrFail()?->id,
                        'quote' => data_get($data, 'quote'),
                        'registry_id' => data_get($data, 'registry_id'),
                        'other_breadcrumbs' => data_get($data, 'other_breadcrumbs'),
                        'business_branch_id' => request()->branch,
                        ]);
                    
                    event(new WidgetNotification($booking, [
                        'title' => "New Booking",
                        'content' => $customer->full_name . " " . Carbon::parse($booking->schedule_date)->format('M d')." ". data_get($data, 'time'),
                        'icon' => null,
                        'image' => null
                    ]));
                }
            });

            return response()->json(['status' => 'Successfully Booked']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'Validation Error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            // Log full error details with stack trace
            Log::error('Booking Error: ' . $e->getMessage(), [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'status' => 'Error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
