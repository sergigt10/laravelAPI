<?php

    if (!function_exists('getFlagPath')) {
        // Banderes idioma
        function getFlagPath(string $lang): string
        {
            $flags = [
                'cat' => 'catala.svg',
                'esp' => 'espana.svg',
                'eng' => 'gran-bretana.svg'
            ];

            $flag = $flags[$lang] ?? 'catala.svg';

            return asset('backend/images/banderes/' . $flag);
        }
    }