<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\TranslationModel; // Trait de traduccions

abstract class BaseModel extends Model
{
    use TranslationModel;

    /**
     *  Mètode interceptar crides a propietats que no existeixen físicament. En aquest cas, per agafar les traduccions de la base de dades.
     */
    public function __get($key)
    {
        // Si la propietat ja existeix en el model (atributs de la taula o relacions)
        // Si és una relació o una columna real, la retorna normalment.
        $attribute = parent::__get($key);

        if ($attribute !== null) {
            return $attribute;
        }

        // Si el resultat és null
        // Si no existeix, provem de buscar-la com una traducció usant el Trait
        // Això ens permet fer: $portada->titol_slide_destacat sense tenir l'accessor creat
        return $this->getTranslation($key, app()->getLocale()) ?? '';
    }
}