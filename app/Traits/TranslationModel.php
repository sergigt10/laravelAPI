<?php

    namespace App\Traits;

    trait TranslationModel
    {
        /**
         *  Recupera un camp específic d'una traducció segons l'idioma.
         */
        public function getTranslation(string $field, string $lang)
        {
            // Recuperem el mapa des del fitxer de configuració
            $locales = config('backend-settings.locales_map');

            // Si no hi és, usem el que ens han passat per defecte
            $db_lang = $locales[$lang] ?? $lang;

            // Si translations és null, retornem null directament
            if (!$this->translations) {
                return null;
            }

            $translation = $this->translations->where('locale', $db_lang)->first();
            return $translation ? $translation->{$field} : null;
        }

        /**
         *  Recupera un camp específic d'una traducció. En aquest cas només el títol
         */
        public function getTitolAttribute()
        {
            // Si estem al backend, forcem el català per a la gestió
            if (request()->is('backend/*')) {
                return $this->getTranslation('titol', 'ca') ?? 'Sense títol';
            }

            // Si estem al frontend, usem l'idioma actiu de l'aplicació
            return $this->getTranslation('titol', app()->getLocale());
        }
    }