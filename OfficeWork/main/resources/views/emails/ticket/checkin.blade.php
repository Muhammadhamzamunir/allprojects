<x-mail::message>
# Order Confirmed
Dear {{ $customer->full_name }},

We are delighted to confirm your recent order with {{ $business->name }}. We appreciate your trust in our products and services, and we assure you of our commitment to providing a seamless shopping experience.

#    Order Details:

    Order Number: {{ $ticket->uid }}

    Order Date: {{ $ticket->created_at->toDayDateTimeString() }}

#    Item(s) Details:

    Item Name: {{ $fault_item?->description }}
    Item Problem: {{ $fault_item?->detailed_problem }}

Please Track your Order Here

<x-mail::button :url="$url">
Track Order
</x-mail::button>
If you notice any discrepancies or have any special instructions related to your order, please contact our customer support team immediately at {{ $business_branch->branch_phone }} or via email at {{ $business_branch->branch_email }}. We are here to assist you with any concerns you may have.

We want to assure you that we will process your order promptly and keep you updated on its status throughout the delivery process. You will receive a shipping confirmation email with tracking information as soon as your package is dispatched.

Once again, thank you for choosing {{ $business->name }}. If you have any further questions or require any assistance, please feel free to reach out to us.

We look forward to serving you and hope you have a fantastic experience with our products.

Thanks,
{{ $business->name }}
{{ $business->branch_phone }}
{{ $business->branch_email }}
</x-mail::message>
