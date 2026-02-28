@props([
    'id',               # ID únic per el colapsable (ex: ui-blog)
    'icon',             # Icona (ex: mdi-apps)
    'title',            # Text del menú (ex: Blog)
    'activePattern',    # Url per obrir el menú (ex: *blogs*)
    'sublinks' => []    # Array d'enllaços': [['url' => '...', 'label' => '...', 'active' => '...'], ...]
])

@php
    $isOpen = request()->is($activePattern);
@endphp

<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#{{ $id }}" 
        aria-expanded="{{ $isOpen ? 'true' : 'false' }}" aria-controls="{{ $id }}">
        <i class="mdi {{ $icon }} menu-icon"></i>
        <span class="menu-title">{{ $title }}</span>
        <i class="menu-arrow"></i>
    </a>
    <div class="collapse {{ $isOpen ? 'show' : '' }}" id="{{ $id }}">
        <ul class="nav flex-column sub-menu">
            @foreach($sublinks as $link)
                @php
                    // Controlem si activar el boto o no
                    $isActive = false;
                    if ($link['label'] === 'Modificar') {
                        // request()->is('backend/blogs')
                        $isActive = request()->is($link['active']) || (request()->is($link['active'] . '/*') && !request()->is('*/create'));
                    } else {
                        $isActive = request()->is($link['active']);
                    }
                @endphp
                <li class="nav-item"> 
                    <a class="nav-link {{ $isActive ? 'active' : '' }}" 
                        href="{{ $link['url'] }}">
                        {{ $link['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</li>