# Demo Request Test Suite

## Overview
This test suite comprehensively tests the request-demo functionality to ensure it works correctly.

## Test File Location
`tests/Feature/DemoRequestTest.php`

## How to Run Tests

Run all demo request tests:
```bash
php artisan test --filter DemoRequestTest
```

Run a specific test:
```bash
php artisan test --filter test_successful_demo_request_creates_lead_and_dispatches_job
```

## Test Cases Covered

### ✅ Success Cases (6 tests)

1. **Successful demo request with all fields**
   - Tests that a complete demo request creates a Lead record
   - Verifies job dispatch for email notification
   - Checks database record creation

2. **Demo request with only required fields**
   - Tests with minimal data (name, email, phone)
   - Ensures optional fields are not mandatory

3. **Valid international phone numbers**
   - Tests phone numbers from different countries (US, UK, Australia, India)
   - Validates the phone regex pattern

4. **Optional fields storage**
   - Verifies all optional fields are stored correctly
   - Tests business_name, business_website, items, previous_system, etc.

5. **Items field with JSON**
   - Tests that items field accepts and stores valid JSON
   - Verifies JSON data integrity

6. **Response contains created lead data**
   - Verifies API response structure
   - Checks that all fields are returned correctly

### ❌ Validation Error Cases (8 tests)

1. **Missing full_name**
   - Ensures full_name is required

2. **Missing email**
   - Ensures email is required

3. **Invalid email format**
   - Tests email format validation

4. **Missing phone_number**
   - Ensures phone_number is required

5. **Invalid phone_number format**
   - Tests phone number regex validation

6. **Full_name exceeds max length**
   - Tests 255 character limit

7. **Email exceeds max length**
   - Tests 255 character limit

8. **Throttle middleware limits**
   - Verifies rate limiting (6 requests per minute)
   - Ensures 7th request returns 429 status

## Important Notes

### Email Validation
- The tests use `@gmail.com` addresses because the validation includes DNS checks (`email:rfc,dns`)
- Test emails with `@example.com` will fail due to DNS validation

### Session vs JSON Responses
- The tests check for `assertSessionHasErrors` instead of `assertJsonValidationErrors`
- This is because the route is a web route, not an API route
- Laravel redirects back with session errors on validation failures

### Queue Testing
- Uses `Queue::fake()` to prevent actual job execution during tests
- Validates that jobs are dispatched without running them

### Status Codes
- Successful requests return `201 Created`
- Validation errors redirect (no specific status check needed)
- Throttled requests return `429 Too Many Requests`

## Database Setup

These tests use the `RefreshDatabase` trait, which:
- Migrates the database before each test
- Rolls back changes after each test
- Ensures test isolation

## Dependencies

The tests require:
- Laravel Testing Framework
- PHPUnit
- Queue Facade for job testing
- Database with `leads` table

## Coverage

The test suite covers:
- ✅ Model creation (Lead)
- ✅ Validation rules (all fields)
- ✅ Job dispatch (SendDemoRegistrationMailJob)
- ✅ Database transactions
- ✅ Rate limiting/throttling
- ✅ Required vs optional fields
- ✅ Data type validation (JSON, email, phone)
- ✅ Length constraints
- ✅ Response structure

## Future Enhancements

Consider adding:
- Test for disposable email detection (`indisposable` rule)
- Test for database transaction rollback on error
- Test for concurrent requests
- Integration tests with actual email sending

