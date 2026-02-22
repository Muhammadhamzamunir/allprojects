<x-mail::message>
Hi {{ $data->full_name }},

Thanks for attending the Fixitize demo! To get started, please complete your registration by clicking the link below:

[{{ 'https://app.fixitize.com/register/' . $data->invitation_token }}]({{ 'https://app.fixitize.com/register/' . $data->invitation_token }})

Once registered, you’ll have full access to the system. If you have any issues logging in, feel free to contact our support team at support@fixitize.com. Welcome to Fixitize!

If you have any questions or need assistance, feel free to reach out.

We look forward to having you onboard!

Best regards,

The Fixitize Team

</x-mail::message>
