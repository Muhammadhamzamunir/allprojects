<?php

namespace App\Console\Commands;

use App\Http\Services\Database\InventoryService;
use App\Http\Services\Database\UserService;
use Illuminate\Console\Command;

class TestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 't:c';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'TESTING';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
//        $nums1 = [1,2,3,0,0,0]; $m=3; $nums2 = [2,5,6]; $n=3;
//        function mergeSortedArrays(&$nums1, $m, $nums2, $n) {
//            $i = $m - 1; // Last element index of the first part of nums1
//            $j = $n - 1; // Last element index of nums2
//            $k = $m + $n - 1; // Last element index of the whole nums1
//
//            // Merge in reverse order
//            while ($j >= 0) {
//                if ($i >= 0 && $nums1[$i] > $nums2[$j]) {
//                    // If current element of nums1 is greater, put it in the right position
//                    $nums1[$k] = $nums1[$i];
//                    $i--;
//                } else {
//                    // Otherwise, put the current element of nums2
//                    $nums1[$k] = $nums2[$j];
//                    $j--;
//                }
//                $k--;
//            }
//
//            return $nums1;
//        }
//        $response = mergeSortedArrays($nums1, $m, $nums2, $n);


    }
}
