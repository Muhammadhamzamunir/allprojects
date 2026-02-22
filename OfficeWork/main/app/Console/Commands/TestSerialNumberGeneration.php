<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestSerialNumberGeneration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:serial-generation {type=product}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test serial number generation with different templates';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->argument('type');
        
        $this->info("Testing serial number generation for type: {$type}");
        $this->newLine();
        
        // Test validation function
        $templates = [
            'P-{C:4}-{YYMMDD}',
            'ASSET-{C:3}-{DDMMYY}',
            'INV-{YYYY}-{C:5}',
            'A-{C:4}{YYMMDD}',
            'INVALID@TEMPLATE#123',
        ];
        
        $this->info('Testing template validation:');
        $this->newLine();
        
        foreach ($templates as $template) {
            $result = validateSerialNumberTemplate($template);
            
            $status = $result['valid'] ? '<fg=green>✓ VALID</>' : '<fg=red>✗ INVALID</>';
            $this->line("Template: {$template}");
            $this->line("Status: {$status}");
            $this->line("Message: {$result['message']}");
            if ($result['example']) {
                $this->line("Example: {$result['example']}");
            }
            $this->newLine();
        }
        
        // Test serial number generation
        $this->info('Testing serial number generation:');
        $this->newLine();
        
        try {
            for ($i = 1; $i <= 5; $i++) {
                $serial = generateSerialNumber(['type' => $type]);
                $this->line("Generated #{$i}: {$serial}");
            }
            
            $this->newLine();
            $this->info('✓ Serial number generation test completed successfully!');
        } catch (\Exception $e) {
            $this->error('✗ Error generating serial numbers: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
