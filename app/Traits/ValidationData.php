<?php

    namespace App\Traits;

    trait ValidationData
    {
        /** 
         *  Validar les dades inserades en el form.
         */
        protected function validateData($request, array $customBase = [], bool $isNotUpdate = true, array $transFields = [])
        {
            // Controlem si la descripció té contingut
            if ($request->has('translations')) {
                $translations = $request->input('translations');
                $hasChanges = false; // Variable de control per evitar entrar sino s'ha modifcat res

                foreach ($translations as $lang => $fields) {
                    foreach ($fields as $key => $value) {
                        // Verifiquem si el nom del camp conté 'descripcio'
                        if (str_contains($key, 'descripcio')) {
                            // Si el valor és buit de Summernote o no té text real
                            if ($value == '<p><br></p>' || trim(strip_tags($value, '<span>,<div>')) == '') {
                                if (!is_null($value)) {
                                    $translations[$lang][$key] = null;
                                    $hasChanges = true; 
                                }
                            }
                        }
                    }
                }
                // Sincronitzem les dades un altre cop per notificar els canvis, s'hi han sigut modificades
                if ($hasChanges) {
                    $request->merge(['translations' => $translations]);
                }
            }
            // Laravel amb la funció validate comprova que tota la informació sigui correcte.
            return $request->validate(array_merge(
                $customBase,
                $this->validationRules($isNotUpdate, $transFields)
            ));
        }

        /**
         *  Genera les regles de validació dinàmiques per idiomes.
         *
         *  @return array
         */
        protected function validationRules(bool $isNotUpdate = true, array $transFields = ['titol']): array
        {
            $rules = [];
            $languages = config('backend-settings.languages'); // cat, esp, eng
            
            foreach ($languages as $lang) {
                foreach ($transFields as $field) {
                    // translations.cat.titol_slide
                    $rules["translations.{$lang}.{$field}"] = 'required|filled';
                }
            }

            if ($this->generateImages && $isNotUpdate) {
                for ($i = 1; $i <= $this->numImages; $i++) {
                    $rules["imatge{$i}"] = ($i === 1) ? 'required|mimes:jpeg,png,jpg,gif,svg|max:10240' : 'required|mimes:jpeg,png,jpg,gif,svg|max:10240';
                }
            }

            return $rules;
        }
    }