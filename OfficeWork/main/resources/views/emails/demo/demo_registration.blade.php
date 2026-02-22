<x-mail::message>
    Hello Admin, <br><br>A new user has applied for a demo on Fixitize. Here are the details of the user who has shown interest:
    <br><br><b>Full Name</b>: {{ $data->full_name }}<br>
    <b>Email Address</b>: {{ $data->email }}<br>
    <b>Phone Number</b>: {{ $data->phone_number }}<br>
    <b>No. of Employees</b>: {{ $data->no_of_employees }}<br>
    <b>Business Website</b>: {{ $data->business_website }}<br>
    <b>Business Type</b>: @foreach(json_decode($data->items) as $item) {{ $item }} @endforeach<br>
    <b>Previous System</b>: {{ $data->previous_system }}<br>
    <b>Note</b>: {{ $data->additional }}<br>
    <b>Application Date</b>: {{ \Carbon\Carbon::now()->format('M d Y, g:i A') }}<br><br>
    Please follow up to provide the necessary assistance and information to help them get started.<br><br>
    Best Regards,<br>
    Fixitize
</x-mail::message>
