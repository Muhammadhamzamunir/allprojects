<?php

namespace Database\Seeders\tenant;

use App\Http\Services\Api\AccessoryService;
use App\Http\Services\Api\TemplateService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class DefaultPrintTemplatesSeeder extends Seeder
{
    /**
     * @return void
     */
    public function run(): void
    {
        Log::info("Database\Seeders\\tenant\DefaultPrintTemplatesSeeder .................. RUNNING");
        $templates = [
            [
                "name" => "Workorder Summary",
                'type' => "print",
                "metadata" => [
                    "size" => "A4",
                    "width" => 8.27,
                    "height" => 11.69,
                    "width_unit" => "in",
                    "entity_type" => "Work Order",
                    "height_unit" => "in",
                    "printer_type" => "Full Page"
                ],
                'html' => '<div style="width: 100%; font-family: Inter, Helvetica, Arial, sans-serif; font-size: 12px; color: #1f2937;"><!-- Header -->
                                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <div>
                                <h1 style="font-size: 1.5rem; font-weight: bold; margin-bottom: 0;">Work Order</h1>
                                <p style="margin: 0.25rem 0; font-weight: bold;">{Workorder Number}</p>
                                <p style="margin: 0;">Issue Date: {Issue Date}</p>
                                <p style="margin: 0;">Due Date: {Due Date}</p>
                                </div>
                                <div>&nbsp; {QR Code}</div>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-top: 2rem;">
                                <div style="width: 48%;">
                                <p style="font-weight: 600; margin: 0;">Customer</p>
                                <p style="margin: 0.5rem 0 0 0;">{Customer Name}</p>
                                <p style="margin: 0;">Contact Details: {Customer Email}</p>
                                <p style="margin: 0;">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; {Customer Phone}</p>
                                <p style="margin: 0;">Address: {Customer Address}</p>
                                </div>
                                <div style="width: 48%;">
                                <p style="font-weight: 600; margin: 0;">Business</p>
                                <p style="margin: 0.5rem 0 0 0;">{Business Name}</p>
                                <p style="margin: 0;">Contact Details:&nbsp;{Business Email}</p>
                                <p style="margin: 0;">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;{Business Phone}</p>
                                <p style="margin: 0;">Address: {Business Address}</p>
                                </div>
                                </div>
                                <!-- Asset / Service Info -->
                                <div style="margin-top: 2rem;">
                                <p style="font-weight: 600; margin-bottom: 0.5rem;">Asset / Service</p>
                                <p style="margin: 0;">{Asset Name}</p>
                                <p style="margin: 0;">Serial Number: {Asset Serial Number}</p>
                                </div>
                                <!-- Invoice Table -->
                                <div style="margin-top: 2rem;">
                                <table style="width: 100%; border-collapse: collapse; font-size: 12px; height: 61px;">
                                <thead>
                                <tr style="border-bottom: 1px solid rgb(209, 213, 219); height: 30.5px;">
                                <th style="text-align: left; padding: 0.5rem; width: 28.9406%;">Description</th>
                                <th style="text-align: right; padding: 0.5rem; width: 24.2894%;">Qty</th>
                                <th style="text-align: right; padding: 0.5rem; width: 24.4186%;">Unit Price</th>
                                <th style="text-align: right; padding: 0.5rem; width: 22.2222%;">Amount</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr style="height: 30.5px;">
                                <td style="padding: 0.5rem; width: 28.9406%;">{Item Name}<br>{Warranty}</td>
                                <td style="text-align: right; padding: 0.5rem; width: 24.2894%;">{Item Qty}</td>
                                <td style="text-align: right; padding: 0.5rem; width: 24.4186%;">{Item Unit Price}</td>
                                <td style="text-align: right; padding: 0.5rem; width: 22.2222%;">{Item Amount}</td>
                                </tr>
                                </tbody>
                                </table>
                                </div>
                                <!-- Subtotal / Total / Amount Due (Outside Table) -->
                                <div style="margin-top: 1.5rem; width: 100%;">
                                <div style="display: flex; justify-content: space-between;">
                                <div style="width: 74.3983%; text-align: right; padding: 0.5rem;">Subtotal</div>
                                <div style="width: 25.6013%; text-align: right; padding: 0.5rem;">{Subtotal}</div>
                                </div>
                                <div style="display: flex; justify-content: space-between;">
                                <div style="width: 74.3983%; text-align: right; padding: 0.5rem;">Total</div>
                                <div style="width: 25.6013%; text-align: right; padding: 0.5rem;">{Total}</div>
                                </div>
                                <div style="display: flex; justify-content: space-between; font-weight: bold;">
                                <div style="width: 74.3983%; text-align: right; padding: 0.5rem;">Amount Due</div>
                                <div style="width: 25.6013%; text-align: right; padding: 0.5rem;">{Amount Due}</div>
                                </div>
                                </div>
                                <!-- Payment Link -->
                                <div style="text-align: right; margin-top: 1rem;">&nbsp;</div>
                                <div style="margin-top: 1rem; text-align: center;"><strong>Thank you for business!</strong></div>
                                <div style="margin-top: 1rem;">All purchases come with a 7-day return policy from the date of the original invoice and must be returned complete with all original packaging. Some returns may incur a restocking fee determined at the time of the return. Most items do come with a 1 year manufacturer warranty unless it is a refurbished item. If there is a manufacturer warranty you must contact them for warranty repair or replacement. The following items are not returnable: Software, Printers, Scanners, Ink Cartridges, toner, refurbished laptops. All computer systems built by us with our logo sticker on them have a 1 year parts warranty, and 3 years labor. If anyone besides us works on the machine the warranty is no longer valid.</div>
                                <div style="margin-top: 1rem; text-align: left;">&nbsp;</div>
                                <div style="margin-top: 1rem; text-align: left;">&nbsp;</div>
                                <!-- Customer and Business Info -->
                                <div style="display: flex; justify-content: space-between; margin-top: 2rem;">
                                <div style="width: 48%;">
                                <p style="margin: 0;">Store Manager Signature: ______________________</p>
                                <p style="margin: 0;">&nbsp;</p>
                                <p style="margin: 0;">&nbsp;</p>
                                <p style="margin: 0;">&nbsp;</p>
                                <p style="margin: 0;">&nbsp;</p>
                                <p style="margin: 0;">&nbsp;</p>
                                </div>
                                <div style="width: 48%;">
                                <p style="margin: 0;">Customer Signature: ______________________</p>
                                <p style="margin: 0;">&nbsp;</p>
                                <p style="text-align: left;">&nbsp;</p>
                                <p style="text-align: left;">&nbsp;</p>
                                <p style="text-align: left;">{Barcode}<br>{Barcode Number}</p>
                                </div>
                                </div>
                            </div>',
            ],
            [
                "name" => "Order Label",
                'type' => "print",
                "metadata" => [
                    "size" => "Custom",
                    "width" => 4,
                    "height" => 2,
                    "width_unit" => "in",
                    "entity_type" => "Work Order",
                    "height_unit" => "in",
                    "printer_type" => "Label"
                ],
                'html' => '<div style="width: 4in; height: 2in; padding: 10px; border: 1px solid #000; border-radius: 15px; font-family: Arial, sans-serif; font-size: 12px; box-sizing: border-box; margin: 0 auto; display: block; text-align: left;"><!-- Ticket Info -->
                                <div style="display: flex; justify-content: space-between; font-size: 12px;">
                                <div style="flex: 1;">{Workorder Number}</div>
                                <div style="flex: 1;">Device: {Asset Name}</div>
                                </div>
                                <!-- Customer and Contact -->
                                <div style="display: flex; justify-content: space-between; font-size: 12px;">
                                <div style="flex: 1;">Customer: {Customer Name}</div>
                                <div style="flex: 1;">Serial: {Asset Serial Number}</div>
                                </div>
                                <!-- Passcode and BIN -->
                                <div style="display: flex; justify-content: space-between; font-size: 12px;">
                                <div style="flex: 1;">Contact: {Customer Phone}</div>
                                <div style="flex: 1;">Location: {Asset Location}</div>
                                </div>
                                <!-- Barcode -->
                                <div style="text-align: center; margin-top: 10px;">{Barcode}</div>
                            </div>',
            ],
            [
                "name" => "Estimate/Quote",
                'type' => "print",
                "metadata" => [
                    "size" => "A4",
                    "width" => 8.27,
                    "height" => 11.69,
                    "width_unit" => "in",
                    "entity_type" => "Quote",
                    "height_unit" => "in",
                    "printer_type" => "Full Page"
                ],
                'html' => '<div style="width: 100%; font-family: Inter, Helvetica, Arial, sans-serif; font-size: 12px; color: #1f2937;"><!-- Header -->
                                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <div>
                                <h1 style="font-size: 1.5rem; font-weight: bold; margin-bottom: 0;"><span class="text-2xl font-bold text-gray-900">ESTIMATE/QUOTE</span></h1>
                                <p style="margin: 0;">Issue Date: {Issue Date} (Valid for 15 Days)</p>
                                </div>
                                <div>&nbsp;&nbsp;</div>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-top: 2rem;">
                                <div style="width: 48%;">
                                <p style="font-weight: 600; margin: 0;">Customer</p>
                                <p style="margin: 0.5rem 0 0 0;">{Customer Name}</p>
                                <p style="margin: 0;">Contact Details: {Customer Email}</p>
                                <p style="margin: 0;">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; {Customer Phone}</p>
                                <p style="margin: 0;">Address: {Customer Address}</p>
                                </div>
                                <div style="width: 48%;">
                                <p style="font-weight: 600; margin: 0;">Business</p>
                                <p style="margin: 0.5rem 0 0 0;">{Business Name}</p>
                                <p style="margin: 0;">Contact Details:&nbsp;{Business Email}</p>
                                <p style="margin: 0;">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;{Business Phone}</p>
                                <p style="margin: 0;">Address: {Business Address}</p>
                                </div>
                                </div>
                                <!-- Asset / Service Info -->
                                <div style="margin-top: 2rem;">
                                <p style="font-weight: 600; margin-bottom: 0.5rem;">Asset / Service</p>
                                <p style="margin: 0;">{Asset Name}</p>
                                <p style="margin: 0;">Serial Number: {Asset Serial Number}</p>
                                </div>
                                <!-- Invoice Table -->
                                <div style="margin-top: 2rem;">
                                <table style="width: 100%; border-collapse: collapse; font-size: 12px; height: 61px;">
                                <thead>
                                <tr style="border-bottom: 1px solid rgb(209, 213, 219); height: 30.5px;">
                                <th style="text-align: left; padding: 0.5rem; width: 28.9406%;">Description</th>
                                <th style="text-align: right; padding: 0.5rem; width: 24.2894%;">Qty</th>
                                <th style="text-align: right; padding: 0.5rem; width: 24.4186%;">Unit Price</th>
                                <th style="text-align: right; padding: 0.5rem; width: 22.2222%;">Amount</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr style="height: 30.5px;">
                                <td style="padding: 0.5rem; width: 28.9406%;">{Item Name}<br>{Warranty}</td>
                                <td style="text-align: right; padding: 0.5rem; width: 24.2894%;">{Item Qty}</td>
                                <td style="text-align: right; padding: 0.5rem; width: 24.4186%;">{Item Unit Price}</td>
                                <td style="text-align: right; padding: 0.5rem; width: 22.2222%;">{Item Amount}</td>
                                </tr>
                                </tbody>
                                </table>
                                </div>
                                <!-- Subtotal / Total / Amount Due (Outside Table) -->
                                <div style="margin-top: 1.5rem; width: 100%;">
                                <div style="display: flex; justify-content: space-between;">
                                <div style="width: 74.3983%; text-align: right; padding: 0.5rem;">Subtotal</div>
                                <div style="width: 25.6013%; text-align: right; padding: 0.5rem;">{Subtotal}</div>
                                </div>
                                <div style="display: flex; justify-content: space-between;">
                                <div style="width: 74.3983%; text-align: right; padding: 0.5rem;">Total</div>
                                <div style="width: 25.6013%; text-align: right; padding: 0.5rem;">{Total}</div>
                                </div>
                                </div>
                                <!-- Payment Link -->
                                <div style="text-align: right; margin-top: 1rem;"><a style="font-size: 0.75rem; color: #2563eb; text-decoration: underline;" href="#">Pay online</a></div>
                                <div style="text-align: right; margin-top: 1rem;">&nbsp;</div>
                                <div style="margin-top: 1rem; text-align: center;"><strong>Thank you for business!</strong></div>
                                <div style="margin-top: 1rem;">All purchases come with a 7-day return policy from the date of the original invoice and must be returned complete with all original packaging. Some returns may incur a restocking fee determined at the time of the return. Most items do come with a 1 year manufacturer warranty unless it is a refurbished item. If there is a manufacturer warranty you must contact them for warranty repair or replacement. The following items are not returnable: Software, Printers, Scanners, Ink Cartridges, toner, refurbished laptops. All computer systems built by us with our logo sticker on them have a 1 year parts warranty, and 3 years labor. If anyone besides us works on the machine the warranty is no longer valid.</div>
                                <div style="margin-top: 1rem; text-align: left;">&nbsp;</div>
                                <div style="margin-top: 1rem; text-align: left;">&nbsp;</div>
                                <!-- Customer and Business Info -->
                                <div style="display: flex; justify-content: space-between; margin-top: 2rem;">
                                <div style="width: 48%;">
                                <p style="margin: 0;">Store Manager Signature: ______________________</p>
                                <p style="margin: 0;">&nbsp;</p>
                                </div>
                                <div style="width: 48%;">
                                <p style="margin: 0;">Customer Signature: {Signature}</p>
                                <p style="margin: 0;">&nbsp;</p>
                                <p style="text-align: left;">&nbsp;</p>
                                <p style="text-align: left;">&nbsp;</p>
                                <p style="text-align: left;">{Barcode}&nbsp; &nbsp;&nbsp;</p>
                                </div>
                                </div>
                            </div>',
            ],
            [
                "name" => "Invoice",
                'type' => "print",
                "metadata" => [
                    "size" => "A4",
                    "width" => 8.27,
                    "height" => 11.69,
                    "width_unit" => "in",
                    "entity_type" => "Invoice",
                    "height_unit" => "in",
                    "printer_type" => "Full Page"
                ],
                'html' => '<div style="width: 100%; font-family: Inter, Helvetica, Arial, sans-serif; font-size: 12px; color: #1f2937;"><!-- Header -->
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                <h1 style="font-size: 1.5rem; font-weight: bold; margin-bottom: 0;"><span class="text-2xl font-bold text-gray-900">Invoice</span></h1>
                <p style="margin: 0;">Issue Date: {Issue Date} (Valid for 15 Days)</p>
                </div>
                <div>&nbsp;&nbsp;</div>
                </div>
                <div style="display: flex; justify-content: space-between; margin-top: 2rem;">
                <div style="width: 48%;">
                <p style="font-weight: 600; margin: 0;">Customer</p>
                <p style="margin: 0.5rem 0 0 0;">{Customer Name}</p>
                <p style="margin: 0;">Contact Details: {Customer Email}</p>
                <p style="margin: 0;">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; {Customer Phone}</p>
                <p style="margin: 0;">Address: {Customer Address}</p>
                </div>
                <div style="width: 48%;">
                <p style="font-weight: 600; margin: 0;">Business</p>
                <p style="margin: 0.5rem 0 0 0;">{Business Name}</p>
                <p style="margin: 0;">Contact Details:&nbsp;{Business Email}</p>
                <p style="margin: 0;">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;{Business Phone}</p>
                <p style="margin: 0;">Address: {Business Address}</p>
                </div>
                </div>
                <!-- Asset / Service Info -->
                <div style="margin-top: 2rem;">
                <p style="font-weight: 600; margin-bottom: 0.5rem;">Asset / Service</p>
                <p style="margin: 0;">{Asset Name}</p>
                <p style="margin: 0;">Serial Number: {Asset Serial Number}</p>
                </div>
                <!-- Invoice Table -->
                <div style="margin-top: 2rem;">
                <table style="width: 100%; border-collapse: collapse; font-size: 12px; height: 61px;">
                <thead>
                <tr style="border-bottom: 1px solid rgb(209, 213, 219); height: 30.5px;">
                <th style="text-align: left; padding: 0.5rem; width: 28.9406%;">Description</th>
                <th style="text-align: right; padding: 0.5rem; width: 24.2894%;">Qty</th>
                <th style="text-align: right; padding: 0.5rem; width: 24.4186%;">Unit Price</th>
                <th style="text-align: right; padding: 0.5rem; width: 22.2222%;">Amount</th>
                </tr>
                </thead>
                <tbody>
                <tr style="height: 30.5px;">
                <td style="padding: 0.5rem; width: 28.9406%;">{Item Name}<br>{Warranty}</td>
                <td style="text-align: right; padding: 0.5rem; width: 24.2894%;">{Item Qty}</td>
                <td style="text-align: right; padding: 0.5rem; width: 24.4186%;">{Item Unit Price}</td>
                <td style="text-align: right; padding: 0.5rem; width: 22.2222%;">{Item Amount}</td>
                </tr>
                </tbody>
                </table>
                </div>
                <!-- Subtotal / Total / Amount Due (Outside Table) -->
                <div style="margin-top: 1.5rem; width: 100%;">
                <div style="display: flex; justify-content: space-between;">
                <div style="width: 74.3983%; text-align: right; padding: 0.5rem;">Subtotal</div>
                <div style="width: 25.6013%; text-align: right; padding: 0.5rem;">{Subtotal}</div>
                </div>
                <div style="display: flex; justify-content: space-between;">
                <div style="width: 74.3983%; text-align: right; padding: 0.5rem;">Total</div>
                <div style="width: 25.6013%; text-align: right; padding: 0.5rem;">{Total}</div>
                </div>
                </div>
                <!-- Payment Link -->
                <div style="text-align: right; margin-top: 1rem;"><a style="font-size: 0.75rem; color: #2563eb; text-decoration: underline;" href="#">Pay online</a></div>
                <div style="text-align: right; margin-top: 1rem;">&nbsp;</div>
                <div style="margin-top: 1rem; text-align: center;"><strong>Thank you for business!</strong></div>
                <div style="margin-top: 1rem;">All purchases come with a 7-day return policy from the date of the original invoice and must be returned complete with all original packaging. Some returns may incur a restocking fee determined at the time of the return. Most items do come with a 1 year manufacturer warranty unless it is a refurbished item. If there is a manufacturer warranty you must contact them for warranty repair or replacement. The following items are not returnable: Software, Printers, Scanners, Ink Cartridges, toner, refurbished laptops. All computer systems built by us with our logo sticker on them have a 1 year parts warranty, and 3 years labor. If anyone besides us works on the machine the warranty is no longer valid.</div>
                <div style="margin-top: 1rem; text-align: left;">&nbsp;</div>
                <div style="margin-top: 1rem; text-align: left;">&nbsp;</div>
                <!-- Customer and Business Info -->
                <div style="display: flex; justify-content: space-between; margin-top: 2rem;">
                <div style="width: 48%;">
                <p style="margin: 0;">Store Manager Signature: ______________________</p>
                <p style="margin: 0;">&nbsp;</p>
                </div>
                <div style="width: 48%;">
                <p style="margin: 0;">Customer Signature: {Signature}</p>
                <p style="margin: 0;">&nbsp;</p>
                <p style="text-align: left;">&nbsp;</p>
                <p style="text-align: left;">&nbsp;</p>
                <p style="text-align: left;">{Barcode}&nbsp; &nbsp;&nbsp;</p>
                </div>
                </div>
                </div>',
            ],
            [
                "name" => "Receipt",
                'type' => "print",
                "metadata" => [
                    "size" => "80mm",
                    "width" => 80,
                    "height" => 150,
                    "width_unit" => "mm",
                    "entity_type" => "Work Order",
                    "height_unit" => "mm",
                    "printer_type" => "Receipt"
                ],
                'html' => '<div style="background-color: #ffffff; width: 80mm; font-family: Arial, sans-serif;">
                            <h1 style="font-size: 18px; font-weight: bold; text-align: center; color: #1f2937; margin-bottom: 10px;">{Business Name}</h1>
                            <p style="font-size: 12px; color: #4b5563; margin: 5px 0;">Store: {Business Address} | Phone: {Business Phone}</p>
                            <p style="font-size: 12px; color: #4b5563; margin: 5px 0;">Date: {Issue Date}</p>
                            <p style="font-size: 12px; color: #4b5563; margin: 5px 0;">Invoice #{Workorder Number}</p>
                            <table style="width: 100%; margin-top: 10px; border-collapse: collapse;">
                            <thead>
                            <tr>
                            <th style="text-align: left; font-size: 12px; color: #4b5563; padding: 5px;">Description</th>
                            <th style="text-align: right; font-size: 12px; color: #4b5563; padding: 5px;">Amount ($)</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                            <td style="font-size: 12px; padding: 5px;">{Item Name}</td>
                            <td style="font-size: 12px; text-align: right; padding: 5px;">{Item Amount}</td>
                            </tr>
                            </tbody>
                            </table>
                            <div style="margin-top: 10px; text-align: right;">
                            <p style="font-size: 12px;">Subtotal: <span style="font-weight: bold;">{Subtotal}</span></p>
                            <p style="font-size: 12px;">Discount: <span style="font-weight: bold;">0.00</span></p>
                            <p style="font-size: 12px;">Tax: <span style="font-weight: bold;">0.00</span></p>
                            <p style="font-size: 12px;">Total: <span style="font-weight: bold;">{Total}</span></p>
                            </div>
                            <div style="margin-top: 10px; text-align: left;">
                            <p style="font-size: 12px;">Payment Method: Cash</p>
                            <p style="font-size: 12px;">Paid: {Total}</p>
                            <p style="font-size: 12px;">Balance Amount: {Amount Due}</p>
                            </div>
                            <p style="font-size: 12px; color: #4b5563; margin-top: 10px;">Thank you for choosing our gadget repair services. This receipt confirms that we have restored your device to proper working condition through part replacement or necessary adjustments. Please note that data integrity is not guaranteed unless specifically mentioned.</p>
                            <p style="font-size: 12px; color: #4b5563;">For Trading Hours please visit https://fixitze.com</p>
                        </div>',
            ],
        ];

        foreach ($templates as $template) {
            TemplateService::create($template);
        }
        Log::info("Database\Seeders\\tenant\DefaultPrintTemplatesSeeder .................. DONE");
    }
}
