<?php

namespace PRAKTIKUM\Marketplace;

require_once('./halbi.php');
require_once('./Payment.php');

use PRAKTIKUM\Marketplace\produk;
use PRAKTIKUM\Marketplace\Payment;
class jasa {

    use produk;
    
    public function payment(Payment $payment) {
        return $payment->pay();
    }
}