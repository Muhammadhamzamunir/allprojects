<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', 'Helvetica', 'Arial', sans-serif;
        }
    </style>
</head>
<body>
<div class="max-w-4xl mx-auto bg-white p-8">
    <div class="flex justify-between">
        <div>
            <h1 class="text-2xl font-bold">Invoice</h1>
            <p class="mt-2 text-xs font-bold">6AC70380-0004</p>
            <p class="text-xs">Issue Date: October 2, 2024</p>
            <p class="text-xs">Due Date: October 2, 2024</p>
        </div>
        <div>
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR2xQcwKitRgXfqdi34DYlocPSEXD2G2zZipg&s" alt="Instantly Logo" class="h-20">
        </div>
    </div>

    <br>
    <!-- Invoice Second Header -->
    <div class="flex justify-between">
        <div>
            <p class="font-semibold text-xs">Customer</p>
            <p class="mt-2 text-xs">Nauman Azhar</p>
            <p class="text-xs">1 Dorothy Street</p>
            <p class="text-xs">Fawkner Victoria 3060</p>
            <p class="text-xs">Australia</p>
            <p class="text-xs">nomiazhar@gmail.com</p>
        </div>
        <div>
            <p class="font-semibold text-xs">Business</p>
            <p class="mt-2 text-xs">Nauman Azhar</p>
            <p class="text-xs">1 Dorothy Street</p>
            <p class="text-xs">Fawkner Victoria 3060</p>
            <p class="text-xs">Australia</p>
            <p class="text-xs">nomiazhar@gmail.com</p>
        </div>
        <div></div>
    </div>

    <!-- Invoice Amount -->
    <div class="mt-8">
        <p class="font-semibold text-xs">Asset / Service</p>
        <p class="text-xs">Serial Number: 115878979321</p>
        <p class="text-xs">Location: Bin A2</p>
        <p class="text-xs">Issue(s):
            <span>Bad Hard Disk,</span>
            <span>Battery Does Not Charge Properly,</span>
            <span>Camera Not Working,</span>
            <span>Drivers Issue,</span>
            <span>Charging Port Loose</span>
        </p>
        <p class="text-xs">Accessories: Keys</p>
        <p class="text-xs">Note(s): Customer says wheel gets locked everytime</p>
    </div>

    <!-- Invoice Table -->
    <div class="mt-8">
        <table class="w-full border-collapse text-xs">
            <thead>
            <tr class="border-b-2">
                <th class="px-4 py-2 text-left">Description</th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-right">Qty</th>
                <th class="px-4 py-2 text-right">Unit price</th>
                <th class="px-4 py-2 text-right">Amount</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td class="px-4 py-2" colspan="8">Growth Plan<br><span class="text-gray-600">Oct 2 – Nov 2, 2024</span></td>
                <td class="px-4 py-2 text-right">1</td>
                <td class="px-4 py-2 text-right">$37.00</td>
                <td class="px-4 py-2 text-right">$37.00</td>
            </tr>
            </tbody>
            <tfoot>
            <tr>
                <td colspan="10" class="px-4 py-2 text-right">Subtotal</td>
                <td class="px-4 py-2 text-right">$37.00</td>
            </tr>
            <tr>
                <td colspan="10" class="px-4 py-2 text-right">Total</td>
                <td class="px-4 py-2 text-right">$37.00</td>
            </tr>
            <tr>
                <td colspan="10" class="px-4 py-2 text-right font-bold">Amount due</td>
                <td class="px-4 py-2 text-right font-bold">$37.00 USD</td>
            </tr>
            <tr>
                <td colspan="10" class="px-4 text-right">
                </td>
                <td class="px-4 text-right">
                    <a href="#" class="text-blue-600 underline text-xs">Pay online</a>
                </td>
            </tr>
            </tfoot>
        </table>
    </div>

    <!-- Notes Section -->
    <div class="mt-8 text-xs">
        <p class="font-semibold text-xs">Work Notes:</p>
        <p class="mt-2">Arrived on site to find customer needed a quote for stormwater in backyard. In order to proceed we recommend the following:</p>
        <ul class="list-disc list-inside mt-4">
            <li>Obtain dial before you dig plans</li>
            <li>Set out worked area for new works</li>
            <li>Locate drain within the vicinity of the low set lawn area</li>
            <li>Dig and expose existing stormwater services</li>
            <li>Clean and prepare existing section of stormwater</li>
            <li>Cut and remove section of stormwater pipework</li>
            <li>Supply and install PVC stormwater junction</li>
            <li>Supply and install stormwater surface pit x1</li>
            <li>Supply and install new PVC stormwater service</li>
            <li>Supply and install new gravel bed and support</li>
            <li>Concrete encase new works where required</li>
            <li>Backfill worked area</li>
            <li>Restoration of worked area</li>
            <li>Remove debris</li>
        </ul>
        <p class="mt-4 text-gray-600">Please note: If further works required outside of area worked will occur additional costs.</p>
    </div>
</div>
</body>
</html>
