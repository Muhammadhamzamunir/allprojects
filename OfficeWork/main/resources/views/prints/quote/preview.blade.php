<html lang="en">
<head>
    <title>Quote/Estimate</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<div class="bg-gray-100 p-8 min-h-screen">
    <div class="max-w-5xl mx-auto flex justify-between bg-white shadow-lg p-3 mb-2 rounded-lg px-10 items-center">
        <div class="flex gap-2 items-center">
            <h1 class="text-1xl font-bold text-gray-900">{{ $customerQuote->uid }}</h1>
            <div>
                <div class="inline-flex items-center gap-x-1.5 rounded-md px-3 py-1 text-white shadow-sm bg-indigo-600"
                     style="background-color: {{ $customerQuote->status->status_group->color }}">
                    <p class="text-xs font-semibold">{{ ucwords($customerQuote->status->name) }}</p>
                </div>
            </div>
        </div>

        <x-signature-modal
            :open="false"
            id="quoteSignatureModal"
            :quoteId="$customerQuote->id"
            :keyValue="$key"
        />
        <div class="flex ml-2 lg:ml-3 lg:mt-0">
                <span class="sm:ml-3">
                    <span class="sm:ml-3">
                    <button type="button"
                            {{ in_array($customerQuote->status->name, ['estimate - converted', 'estimate - approved', 'estimate - rejected']) ? 'disabled' : '' }}
                            onclick="openSignatureModal('quoteSignatureModal')"
                            class="{{ in_array($customerQuote->status->name, ['estimate - converted', 'estimate - approved', 'estimate - rejected']) ? 'disabled cursor-not-allowed bg-gray-400' : 'bg-green-600 hover:bg-indigo-500' }} inline-flex items-center rounded-md px-3 py-2 text-sm font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="mr-2 size-5">
                              <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                            </svg>
                        Approve
                    </button>
                </span>
                <span class="sm:mx-3">
                    <form method="POST" action="{{ route('quotes.approve-or-reject', ['key' => $key, 'quote' => $customerQuote->id]) }}" style="display: inline;">
                        @csrf
                        <input type="hidden" name="status_name" value="Estimate - Rejected">
                        <button type="submit"
                                {{ in_array($customerQuote->status->name, ['estimate - converted', 'estimate - approved', 'estimate - rejected']) ? 'disabled' : '' }}
                                class="{{ in_array($customerQuote->status->name, ['estimate - converted', 'estimate - approved', 'estimate - rejected']) ? 'disabled cursor-not-allowed bg-gray-400' : 'bg-red-600 hover:bg-indigo-500' }} inline-flex items-center rounded-md px-3 py-2 text-sm font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                 <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                      stroke="currentColor" class="size-5 mr-2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                            </svg>
                            Reject
                        </button>
                     </form>
                </span>
                    <button type="button" onclick="printDocument()"
                            class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                             <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                  stroke="currentColor" class="mr-2 size-5">
                              <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z"/>
                            </svg>
                        Print
                    </button>
                </span>
        </div>
    </div>

    <div class="max-w-5xl mx-auto bg-white shadow-lg p-10 rounded-lg flex flex-col relative min-h-[297mm]"
         id="printable">
        {!! $htmlPreview !!}
    </div>
</div>
<script>
    function printDocument() {
        const content = document.getElementById('printable').innerHTML;

        const printWindow = window.open('', '_blank', 'width=900,height=650');
        printWindow.document.open();
        printWindow.document.write(`
            <html>
                <head>
                    <title>Print Quote</title>
                    <style>
                        body {
                            font-family: sans-serif;
                            padding: 20px;
                        }
                        @media print {
                            body {
                                margin: 0;
                            }
                        }
                    </style>
                    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
                </head>
                <body>
                    ${content}
                </body>
            </html>
        `);
        printWindow.document.close();

        printWindow.onload = function () {
            printWindow.focus();
            printWindow.print();
            printWindow.close();
        };
    }
</script>

</body>

</html>
