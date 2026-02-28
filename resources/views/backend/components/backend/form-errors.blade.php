@if ($errors->any())
    <div class='alert alert-danger' role='alert'>
        <strong>S'han trobat els següents errors:</strong>
        <ul class="mt-2 mb-0">
            @php
                // Noms amigables
                $labels = [
                    'nom' => 'Nom',
                    'actiu' => 'Actiu',
                    'dia' => 'Data',
                    'categoria_id' => 'Categoria',
                    'email' => 'Correu electrònic',
                    'telefon' => 'Telèfon',
                    'url_boto' => 'URL botó',
                    'categoria' => 'Categoria'
                ];

                // Carreguem els noms dels idiomes des del config
                $localesNames = config('backend-settings.languages_names');
            @endphp

            @foreach ($errors->getMessages() as $key => $messages)
                @foreach ($messages as $message)
                    <li>
                        {{-- És una traducció (ex: translations.cat.titol) --}}
                        @if(str_contains($key, 'translations.'))
                            @php 
                                $parts = explode('.', $key); // Explode trosseja la cadena translations.cat.titol = [translations, cat, titol]
                                $langCode = $parts[1] ?? '';  // Agafem l'idioma: cat
                            @endphp
                            <strong>{{ $localesNames[$langCode] ?? $langCode }}:</strong>
                        {{-- És un camp fix definit al nostre array --}}
                        @elseif(isset($labels[$key]))
                            <strong>{{ $labels[$key] }}:</strong>
                        @endif
                        
                        @php
                            $languages = config('backend-settings.languages');
                            // Generem els prefixos dinàmicament: ['translations.cat.', 'translations.esp.', 'translations.eng.', ...]
                            $prefixes = array_map(fn($lang) => "translations.{$lang}.", $languages);
                            // Netegem el prefix de Laravel (translations.cat.titol -> titol)
                            // El camp translations.cat.descripcio_oficina és obligatori = El camp descripcio_oficina és obligatori
                            $cleanMessage = str_replace($prefixes, '', $message);
                            // Afegim accents i netegem guions si n'hi hagués
                            $search = config('backend-settings.cercar');
                            $replace = config('backend-settings.substituir');
                            $finalMessage = str_ireplace($search, $replace, $cleanMessage); // El camp descripció oficina és obligatori
                        @endphp
                        
                        {{ ucfirst($finalMessage) }}
                    </li>
                @endforeach
            @endforeach
        </ul>
    </div>
@endif