<?php

namespace Tests\Feature;

use App\Jobs\SendDemoRegistrationMailJob;
use App\Models\Admin\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class DemoRequestTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test successful demo request submission
     */
    public function test_successful_demo_request_creates_lead_and_dispatches_job(): void
    {
        Queue::fake();

        $requestData = [
            'full_name' => 'John Doe',
            'email' => 'john.doe@gmail.com',
            'phone_number' => '+1234567890',
            'business_name' => 'Tech Repair Shop',
            'business_website' => 'www.techrepair.com',
            'items' => json_encode(['phones', 'tablets', 'computers']),
            'previous_system' => 'Manual spreadsheets',
            'additional' => 'Looking for a comprehensive solution',
            'no_of_employees' => '10',
        ];

        $response = $this->post(route('demo.store'), $requestData);

        $response->assertStatus(201);

        // Assert lead was created in database
        $this->assertDatabaseHas('leads', [
            'full_name' => 'John Doe',
            'email' => 'john.doe@gmail.com',
            'phone_number' => '+1234567890',
            'business_name' => 'Tech Repair Shop',
        ]);

        // Assert job was dispatched
        Queue::assertPushed(SendDemoRegistrationMailJob::class);
    }

    /**
     * Test demo request with only required fields
     */
    public function test_demo_request_with_only_required_fields(): void
    {
        Queue::fake();

        $requestData = [
            'full_name' => 'Jane Smith',
            'email' => 'jane.smith@gmail.com',
            'phone_number' => '+19876543210',
        ];

        $response = $this->post(route('demo.store'), $requestData);

        $response->assertStatus(201);

        $this->assertDatabaseHas('leads', [
            'full_name' => 'Jane Smith',
            'email' => 'jane.smith@gmail.com',
            'phone_number' => '+19876543210',
        ]);

        Queue::assertPushed(SendDemoRegistrationMailJob::class);
    }

    /**
     * Test validation fails when full_name is missing
     */
    public function test_validation_fails_when_full_name_is_missing(): void
    {
        $requestData = [
            'email' => 'test@gmail.com',
            'phone_number' => '+1234567890',
        ];

        $response = $this->post(route('demo.store'), $requestData);

        $response->assertSessionHasErrors(['full_name']);
    }

    /**
     * Test validation fails when email is missing
     */
    public function test_validation_fails_when_email_is_missing(): void
    {
        $requestData = [
            'full_name' => 'John Doe',
            'phone_number' => '+1234567890',
        ];

        $response = $this->post(route('demo.store'), $requestData);

        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test validation fails when email format is invalid
     */
    public function test_validation_fails_when_email_format_is_invalid(): void
    {
        $requestData = [
            'full_name' => 'John Doe',
            'email' => 'invalid-email',
            'phone_number' => '+1234567890',
        ];

        $response = $this->post(route('demo.store'), $requestData);

        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test validation fails when phone_number is missing
     */
    public function test_validation_fails_when_phone_number_is_missing(): void
    {
        $requestData = [
            'full_name' => 'John Doe',
            'email' => 'john@gmail.com',
        ];

        $response = $this->post(route('demo.store'), $requestData);

        $response->assertSessionHasErrors(['phone_number']);
    }

    /**
     * Test validation fails when phone_number format is invalid
     */
    public function test_validation_fails_when_phone_number_format_is_invalid(): void
    {
        $requestData = [
            'full_name' => 'John Doe',
            'email' => 'john@gmail.com',
            'phone_number' => '123', // Too short
        ];

        $response = $this->post(route('demo.store'), $requestData);

        $response->assertSessionHasErrors(['phone_number']);
    }

    /**
     * Test validation passes with valid international phone numbers
     */
    public function test_accepts_valid_international_phone_numbers(): void
    {
        Queue::fake();

        $phoneNumbers = [
            '+14155552671', // US
            '+442071838750', // UK
            '+61291234567', // Australia
            '+919876543210', // India
        ];

        foreach ($phoneNumbers as $index => $phoneNumber) {
            $requestData = [
                'full_name' => 'Test User',
                'email' => 'testuser' . $index . '@gmail.com',
                'phone_number' => $phoneNumber,
            ];

            $response = $this->post(route('demo.store'), $requestData);

            $response->assertStatus(201);
        }
    }

    /**
     * Test that full_name cannot exceed max length
     */
    public function test_validation_fails_when_full_name_exceeds_max_length(): void
    {
        $requestData = [
            'full_name' => str_repeat('a', 256), // Exceeds 255 character limit
            'email' => 'john@gmail.com',
            'phone_number' => '+1234567890',
        ];

        $response = $this->post(route('demo.store'), $requestData);

        $response->assertSessionHasErrors(['full_name']);
    }

    /**
     * Test that email cannot exceed max length
     */
    public function test_validation_fails_when_email_exceeds_max_length(): void
    {
        $requestData = [
            'full_name' => 'John Doe',
            'email' => str_repeat('a', 250) . '@gmail.com', // Exceeds 255 character limit
            'phone_number' => '+1234567890',
        ];

        $response = $this->post(route('demo.store'), $requestData);

        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test optional fields are stored correctly
     */
    public function test_optional_fields_are_stored_correctly(): void
    {
        Queue::fake();

        $requestData = [
            'full_name' => 'John Doe',
            'email' => 'john@gmail.com',
            'phone_number' => '+1234567890',
            'business_name' => 'Repair Shop Inc',
            'business_website' => 'www.repairshop.com',
            'items' => json_encode(['phones', 'tablets']),
            'previous_system' => 'Excel',
            'additional' => 'Need integration with POS',
            'no_of_employees' => '25',
        ];

        $response = $this->post(route('demo.store'), $requestData);

        $response->assertStatus(201);

        $this->assertDatabaseHas('leads', [
            'full_name' => 'John Doe',
            'email' => 'john@gmail.com',
            'business_name' => 'Repair Shop Inc',
            'business_website' => 'www.repairshop.com',
            'previous_system' => 'Excel',
            'additional' => 'Need integration with POS',
            'no_of_employees' => '25',
        ]);
    }

    /**
     * Test that items field accepts valid JSON
     */
    public function test_items_field_accepts_valid_json(): void
    {
        Queue::fake();

        $requestData = [
            'full_name' => 'John Doe',
            'email' => 'john@gmail.com',
            'phone_number' => '+1234567890',
            'items' => json_encode(['phones', 'computers', 'tablets']),
        ];

        $response = $this->post(route('demo.store'), $requestData);

        $response->assertStatus(201);

        $lead = Lead::where('email', 'john@gmail.com')->first();
        $this->assertNotNull($lead);
        // Decode and re-encode to normalize JSON spacing
        $expectedItems = ['phones', 'computers', 'tablets'];
        $this->assertEquals($expectedItems, json_decode($lead->items, true));
    }

    /**
     * Test throttle middleware limits requests
     */
    public function test_throttle_middleware_limits_excessive_requests(): void
    {
        Queue::fake();

        // Make 6 valid requests (the throttle limit)
        for ($i = 0; $i < 6; $i++) {
            $requestData = [
                'full_name' => 'User ' . $i,
                'email' => 'user' . $i . '@gmail.com',
                'phone_number' => '+123456789' . $i,
            ];

            $response = $this->post(route('demo.store'), $requestData);
            $response->assertStatus(201);
        }

        // The 7th request should be throttled
        $requestData = [
            'full_name' => 'User 7',
            'email' => 'user7@gmail.com',
            'phone_number' => '+1234567897',
        ];

        $response = $this->post(route('demo.store'), $requestData);
        $response->assertStatus(429); // Too Many Requests
    }

    /**
     * Test response contains the created lead data
     */
    public function test_response_contains_created_lead_data(): void
    {
        Queue::fake();

        $requestData = [
            'full_name' => 'John Doe',
            'email' => 'john@gmail.com',
            'phone_number' => '+1234567890',
            'business_name' => 'Tech Shop',
        ];

        $response = $this->post(route('demo.store'), $requestData);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'id',
            'full_name',
            'email',
            'phone_number',
            'business_name',
            'created_at',
            'updated_at',
        ]);

        $responseData = $response->json();
        $this->assertEquals('John Doe', $responseData['full_name']);
        $this->assertEquals('john@gmail.com', $responseData['email']);
        $this->assertEquals('+1234567890', $responseData['phone_number']);
        $this->assertEquals('Tech Shop', $responseData['business_name']);
    }
}

