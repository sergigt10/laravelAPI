<?php

    namespace App\Traits;

    /** 
     *  Utilitzat per unificar traits i només una sola crida en els controladors, ja que aquests traits i variables son comuns en tots ells
     */
    trait DefaultContent 
    {
        use GenerateFormData;
        use ValidationData;
        use StoreUpdateData;

        // Variables per defecte dels controladors
        protected bool $generateImages = false;
    }