<?php

namespace PRAKTIKUM\Marketplace;

require_once('./Payment.php');

use PRAKTIKUM\Marketplace\Payment;

class VirtualAccount extends Payment {

    public function pay() {
        return "bayar via va";
    }
}