<?php

    namespace App\Traits;
    
    trait StoreUpdateData
    {
        /** 
         *  Guardar traduccions a la base de dades
         *  Tipus de array que rebem:
         *  $translations = [
         *      "cat" => ["titol" => "Bon dia", "descripcio" => "Sector de menjar"],
         *      "esp" => ["titol" => "Buenos días", "descripcio" => "Sector de comida"]
         *  ]
         */
        protected function saveTranslations($model, array $translations)
        {
            // $locale = cat, esp
            // $fields = [titol, descripcio]
            foreach ($translations as $locale => $fields) {
                $dataToSave = [];
                // $columnName = titol
                // $value = Bon dia
                foreach ($fields as $columnName => $value) {
                    if (str_contains($columnName, 'descripcio')) {
                        $dataToSave[$columnName] = clearTextarea($value);
                    } else {
                        $dataToSave[$columnName] = $value;
                    }
                }

                // Actualitza o insereix les dades
                $model->translations()->updateOrCreate(
                    ['locale' => $locale], // cat
                    $dataToSave // ["titol" => "Bon dia", "descripcio" => "Sector de menjar"]
                );
            }
        }
    }
