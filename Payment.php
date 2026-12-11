<?php

namespace Pbo\Marketplace;

Interface PaymentInterface {

    public function pay();
}

class Payment implements PaymentInterface {

    public function pay() {
        return "Metode Pembayaran";
    }
}