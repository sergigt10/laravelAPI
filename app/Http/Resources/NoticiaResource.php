<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Exceptions\HttpResponseException;

class NoticiaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // 1. Obtenim els idiomes permesos des del teu fitxer de configuració
        $allowedLocales = config('backend-settings.languages');

        // 2. Capturem l'idioma de la petició (?lang=xxx)
        $lang = $request->query('lang');

        // 3. Validació: Si l'usuari demana un idioma que no està al teu array $languages
        if ($lang && !in_array($lang, $allowedLocales)) {
            throw new HttpResponseException(response()->json([
                'status' => 'error',
                'message' => "L'idioma '{$lang}' no és vàlid. Opcions: " . implode(', ', $allowedLocales)
            ], 400));
        }

        // 4. Determinem el locale final (el demanat o el de l'app)
        $locale = $lang ?? app()->getLocale();
        
        // 5. Busquem la traducció corresponent
        $translation = $this->translations->where('locale', $locale)->first();

        return [
            'id'         => $this->id,
            'slug'       => $this->slug,
            'data_publicacio'       => $this->dia ? $this->dia->format('d/m/Y') : null,
            'imatge' => $this->imatge1 ? str_replace('http://127.0.0.1:8000', 'http://192.168.1.140:8000', asset('storage/' . $this->imatge1)) : null,
            'categoria' => $this->categoria,
            // Si no troba l'idioma demanat, agafa el primer que trobi (fallback)
            'titol'      => $translation->titol ?? $this->translations->first()->titol ?? null,
            'descripcio' => $translation->descripcio ?? $this->translations->first()->descripcio ?? null,
            'actiu'      => (bool) $this->actiu,
        ];
    }
}
