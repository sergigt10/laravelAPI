<?php

    if (!function_exists('clearTextarea')) {
        function clearTextarea($value)
        {
            if (empty($value)) return null;
            
            // Caràcters conflictius
            $bad_chars = ["●", "•", "·"];
            $safe_chars = ["&bull;", "&bull;", "&middot;"];
            $value = str_replace($bad_chars, $safe_chars, $value);

            // Neteja de caràcters i espais extranys de Word 
            // Substituïm les cometes "intel·ligents" i guions llargs per normals
            $search = [
                chr(145), chr(146), chr(147), chr(148), // Cometes corbes
                chr(150), chr(151),                     // Guions llargs
                "\xc2\xa0",                              // Espais de no ruptura (UTF-8)
            ];
            $replace = [
                "'", "'", '"', '"', 
                "-", "-", 
                " "
            ];
            $value = str_replace($search, $replace, $value);

            // Només esborrem els estils (style="..."), mantenim les classes
            $value = preg_replace('/ style=".*?"/i', '', $value);

            // Indiquem les etiquetes HTML permeses amb strip_tags
            $value = strip_tags($value, '<br>,<b>,<strong>,<ul>,<li>,<a>,<u>,<i>,<p>,<span>,<div>');

            // Descodificació
            // Trim final per evitar espais buits al principi o al final
            return trim(html_entity_decode($value, ENT_QUOTES, 'UTF-8'));
        }
    }