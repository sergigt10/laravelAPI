@props([
    'col' => '',
    'lang' => null,
    'value' => null,
    'name' => 'titol',
])

@php
    $mayusLang = strtoupper($lang);
    
    // Si ens passen valor, busquem la seva relació amb la taula traduccions
    $translation = $value ? $value->translations->where('locale', $lang)->first() : null;
    // Si la tenim, retornem el valor de la traducció
    $valueInput = $translation ? $translation->{$name} : null;
    
    $inputName = "translations[{$lang}][{$name}]"; // Empaquetar la informació que s'envia desde el navegador cap al servidor. Array multidimensional
    $errorName = "translations.{$lang}.{$name}"; // Desempaquetar la informació
    
    // Controlar accents
    $label = str_replace(
        config('backend-settings.cercar'), 
        config('backend-settings.substituir'), 
        $name
    );
@endphp

<div class="form-group {{ $col }}">
    <label for="{{ $inputName }}">{{ ucfirst($label) }} <x-forms.image-flag :lang="$lang" /> *:</label>

    <!-- 
        old($errorName, $valueInput) $errorName té la informació del name -> translations[cat][titol]. 
        (translations.cat.titol) el passa a punts per buscar fàcilment a l'array de sessió
    -->
    <input
        name="{{ $inputName }}"
        type="text"
        class="form-control @error($errorName) is-invalid @enderror"
        placeholder="{{ ucfirst(str_replace('_', ' ', $label)) }} {{ $mayusLang }}"
        value="{{ old($errorName, $valueInput) }}"
        {{ $attributes }}
    >
    
    @error($errorName)
        <small class="text-danger">Aquest camp és obligatori</small>
    @enderror
</div>