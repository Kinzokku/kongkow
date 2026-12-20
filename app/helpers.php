<?php

// Format angka ke Rupiah, contoh: 150000 -> "Rp 150.000"
function rupiah($amount)
{
    return 'Rp '.number_format($amount, 0, ',', '.');
}
