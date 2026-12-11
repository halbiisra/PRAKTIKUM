<?php

namespace PRAKTIKUM\Marketplace;

require_once('./Payment.php');

use PRAKTIKUM\Marketplace\Payment;

class Qris extends Payment {

    public function pay() {
        return "bayar via Qris";
    }
}