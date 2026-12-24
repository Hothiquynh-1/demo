

<?php

// Lop cha truu tuong
abstract class Payment {

    abstract public function pay($amount): void;

}

// Lop Visa
class VisaPayment extends Payment {

    public function pay($amount): void {
        echo "Visa paid " . number_format($amount) . " VND";
    }

}

// Lop Momo
class MomoPayment extends Payment {

    public function pay($amount): void {
        echo "Momo paid " . number_format($amount) . " VND";
    }

}

// Lop Paypal
class PaypalPayment extends Payment {

    public function pay($amount): void {
        echo "Paypal paid " . number_format($amount) . " VND";
    }

}

?>
