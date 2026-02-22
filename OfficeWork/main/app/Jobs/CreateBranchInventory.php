<?php

namespace App\Jobs;

use App\Http\Services\Api\InventoryService;
use App\Models\Admin\BranchInventory;
use App\Models\Admin\BusinessBranch;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CreateBranchInventory implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $branch;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(BusinessBranch $branch)
    {
        $this->branch = $branch;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Log::info("App\Jobs\CreateBranchInventory .................. RUNNING");

        InventoryService::createBranchInventory($this->branch);

        Log::info("App\Jobs\CreateBranchInventory .................. DONE");

    }
}
