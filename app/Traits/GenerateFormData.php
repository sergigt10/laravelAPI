<?php

    namespace App\Traits;

    trait GenerateFormData
    {
        /**
         *  Generem els elements del Form
         *
         *  @return array
         */
        protected function getFormData(): array
        {
            $languages = config('backend-settings.languages');
            $images = [];

            // Array d'index d'imatges
            $imageIndexes = $this->generateImages ? range(1, $this->numImages) : [];

            // Condicional d'imatges
            if ($this->generateImages) {
                foreach($imageIndexes as $index) {
                    $images[] = [
                        'num' => $index,
                    ];
                }
            }

            return compact('languages', 'images');
        }
    }