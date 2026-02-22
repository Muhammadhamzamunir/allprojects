<?php

namespace App\Http\Services\Core;

use App\Http\Controllers\Admin\item;
use App\Http\Services\Database\BusinessBranchService;
use Mike42\Escpos\CapabilityProfile;
use Mike42\Escpos\PrintConnectors\CupsPrintConnector;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;

class PrinterService
{
    /**
     * @var null
     */
    private $printer;
    function __construct() {
        $this->printer = null;
        $this->items = [];
    }

    public function init($connector_type, $connector_descriptor, $connector_port = 9100) {
        switch (strtolower($connector_type)) {
            case 'cups':
                $connector = new CupsPrintConnector($connector_descriptor);
                break;
            case 'windows':
                $connector = new WindowsPrintConnector($connector_descriptor);
                break;
            case 'network':
                $connector = new NetworkPrintConnector($connector_descriptor);
                break;
            default:
                $connector = new FilePrintConnector("php://stdout");
                break;
        }

        if ($connector) {
            // Load simple printer profile
            $profile = CapabilityProfile::load("default");
            // Connect to printer
            $this->printer = new Printer($connector, $profile);
        } else {
            throw new Exception('Invalid printer connector type. Accepted values are: cups');
        }
    }

    public function print($business, $business_branch, $date, $type, $items, $subtotal, $tax, $discount, $total_amount, $payment_amount, $balance_amount, $uid){
        /* Print top logo */
        $this->printer -> setJustification(Printer::JUSTIFY_CENTER);
//        $this->printer -> graphics($logo);

        /* Name of shop */
        $this->printer -> selectPrintMode(Printer::MODE_DOUBLE_WIDTH);
        $this->printer -> text("$business->name \n");
        $this->printer -> selectPrintMode();
        $this->printer->text("Store: ".$business_branch->branch_name."\n");
        $this->printer->text("Store Manager: ".BusinessBranchService::build()->getUserByRole('store manager')?->full_name."\n");
        $this->printer->text("Phone: ".$business_branch->branch_phone."\n");
        $this->printer -> text($date . "\n");
        $this->printer -> feed();

        /* Title of receipt */
        $this->printer -> setEmphasis(true);
        $this->printer -> text($type."\n");
        $this->printer -> setEmphasis(false);

        /* Items */
        $this->printer -> setJustification(Printer::JUSTIFY_LEFT);
        $this->printer -> setEmphasis(true);
        $this->printer -> text(new item('', '$'));
        $this->printer -> setEmphasis(false);
        foreach ($items as $item) {
            $this->printer -> text($item);
        }
        $this->printer -> setEmphasis(true);
        $this->printer -> feed(1);
        $this->printer -> text($subtotal);
        $this->printer -> setEmphasis(false);
        $this->printer -> feed();
        $this->printer -> setJustification(Printer::JUSTIFY_RIGHT);
        /* Tax and total */
        $this->printer -> text($tax);
        $this->printer -> text($discount);
        $this->printer -> setEmphasis(true);
        $this->printer -> text($total_amount);
        $this->printer -> selectPrintMode();
        $this->printer -> setEmphasis(false);
        $this->printer -> text($payment_amount);
        $this->printer -> text($balance_amount);

        /* Footer */
        $this->printer -> feed(2);
        $this->printer -> setJustification(Printer::JUSTIFY_CENTER);
        $this->printer -> text("Thank you for shopping\n");
        $this->printer -> text("For trading hours, please visit ".$business->email);
        $this->printer -> feed(1);
        /* Barcode */
        $this->printer -> setJustification(Printer::JUSTIFY_CENTER);
        $this->printer->selectPrintMode();
        $this->printer->barcode($uid, Printer::BARCODE_CODE39);
        $this->printer->feed(2);
        $this->printer->cut();
        /* Close printer */
        $this->printer->close();
    }

}
