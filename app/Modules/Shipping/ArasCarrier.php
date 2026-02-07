<?php

class ArasCarrier implements CarrierInterface
{
    public function calculate(float $subtotal): float
    {
        $flat = (float) Helpers::setting('shipping_flat', 0);
        $freeOver = (float) Helpers::setting('shipping_free_over', 0);
        if ($freeOver > 0 && $subtotal >= $freeOver) {
            return 0.0;
        }
        return $flat;
    }
}
