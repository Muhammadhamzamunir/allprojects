<?php

namespace Database\Seeders\tenant;

use App\Http\Services\Api\IssueService;
use App\Http\Services\Api\RegistryService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class DefaultCustomCatalogSeeder extends Seeder
{
    private array $catalogData = [
        'accessories' => [
            ['name' => 'Chargers & Power Adapters (wall, car, USB-C, Lightning)'],
            ['name' => 'USB / Data Cables (USB-A, USB-C, Micro-USB, Lightning)'],
            ['name' => 'Batteries (built-in replacements, removable packs)'],
            ['name' => 'Screen Protectors (tempered glass, film)'],
            ['name' => 'Protective Cases & Covers (silicone, hard shell, folio)'],
            ['name' => 'Memory Cards (microSD, SD adapters)'],
            ['name' => 'Stylus Pens (capacitive, active)'],
            ['name' => 'Headphones & Earbuds (wired, Bluetooth)'],
            ['name' => 'SIM / SD Card Eject Tools'],
            ['name' => 'Charging Docks & Stands']
        ],
        'services' => [
            ['name' => 'Diagnostic & Troubleshooting'],
            ['name' => 'Screen / Glass Replacement'],
            ['name' => 'Battery Replacement & Calibration'],
            ['name' => 'Water / Liquid Damage Repair'],
            ['name' => 'Speaker / Microphone Repair'],
            ['name' => 'Camera Module Repair / Replacement'],
            ['name' => 'Charging Port / Headphone Jack Repair'],
            ['name' => 'Motherboard / Logic Board Repair'],
            ['name' => 'Data Recovery & Backup'],
            ['name' => 'OS Reinstallation & Software Updates'],
            ['name' => 'Virus / Malware Removal'],
            ['name' => 'Device Cleaning & Preventive Maintenance'],
            ['name' => 'Unlocking / Network SIM-Lock Removal'],
            ['name' => 'Accessory Sales & Upgrades'],
            ['name' => 'Custom Firmware / Jailbreak Services']
        ],
        'issues' => [
            ['name' => 'Bad Hard Disk'],
            ['name' => 'Bad keyboard'],
            ['name' => 'Battery Does Not Charge Properly'],
            ['name' => 'Camera not working'],
            ['name' => "Can't connect to wireless network"],
            ['name' => "Dead - Won't Start"],
            ['name' => 'Dim Display'],
            ['name' => 'Display Cracked'],
            ['name' => 'Display flickering'],
            ['name' => 'Drivers issue'],
            ['name' => 'Fan not working'],
            ['name' => 'Overheating'],
            ['name' => 'No sound from speakers'],
            ['name' => 'Touchpad not responsive'],
            ['name' => 'USB ports not working'],
            ['name' => 'Software crashing'],
            ['name' => 'Slow performance'],
            ['name' => "Operating system won't load"],
            ['name' => 'Bluetooth not connecting'],
            ['name' => 'Charging port loose']
        ],
        'locations' => [
            [ 'name' => 'Bin A1'],
            [ 'name' => 'Bin A2'],
            [ 'name' => 'Bin A3'],
        ]
    ];

    /**
     * @return void
     */
    public function run(): void
    {
        Log::info("Database\Seeders\\tenant\DefaultCustomCatalogSeeder .................. RUNNING");

        foreach ($this->catalogData as $type => $items) {
            $parent = RegistryService::build()->create([
                'name' => $type,
                'parent_id' => null,
                'type' => 'group',
                'image' => null,
                'registry_type' => 'custom',
            ]);

            foreach ($items as $item) {
                RegistryService::build()->create([
                    'name' => $item['name'],
                    'parent_id' => $parent->id,
                    'type' => 'value',
                    'image' => null,
                    'registry_type' => 'custom',
                ]);
            }
        }

        Log::info("Database\Seeders\\tenant\DefaultCustomCatalogSeeder .................. DONE");
    }
}
