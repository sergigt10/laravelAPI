@props([
    'col' => '',
    'lang' => null,
    'id' => null,
    'value' => null,
    'name' => 'descripcio', 
])

@php
    // Si ens passen valor, busquem la seva relació amb la taula traduccions
    $translation = $value ? $value->translations->where('locale', $lang)->first() : null;
    // Si la tenim, retornem el valor de la traducció
    $valueTextarea = $translation ? $translation->{$name} : null;
    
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
    <label>{{ ucfirst($label) }} <x-forms.image-flag :lang="$lang" /> *:</label>
    
    <!-- 
        old($errorName, $valueInput) $errorName té la informació del name -> translations[cat][titol]. 
        (translations.cat.titol) el passa a punts per buscar fàcilment a l'array de sessió
    -->
    <textarea
        class="form-control summernote-editor @error($errorName) is-invalid @enderror" 
        id="{{ $id }}" 
        name="{{ $inputName }}"
        {{ $attributes->except(['id']) }}
    >{!! old($errorName, $valueTextarea) !!}</textarea>

    @error($errorName)
        <small class="text-danger">Aquest camp és obligatori</small>
    @enderror
</div>