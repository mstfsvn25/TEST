<?php

interface CarrierInterface
{
    public function calculate(float $subtotal): float;
}
