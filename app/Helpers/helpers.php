<?php

if (! function_exists('numberToRupiah')) {
    function numberToRupiah(int|float|null $nominal): string
    {
        return 'Rp' . number_format((float) ($nominal ?? 0), 0, ',', '.');
    }
}
