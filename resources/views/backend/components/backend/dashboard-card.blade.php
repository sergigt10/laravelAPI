@props([
    'url', 
    'icon', 
    'title'
])

<div class="col-md-3 grid-margin stretch-card">
    <div class="card border-radius-2 bg-dark">
        <a href="{{ $url }}">
            <div class="card-body">
                <div class="d-flex flex-md-column flex-xl-row flex-wrap align-items-center justify-content-between">
                    <div class="icon-rounded-inverse-success icon-rounded-lg">
                        <i class="mdi {{ $icon }}"></i>
                    </div>
                    <div class="text-white">
                        <p class="font-weight-medium mt-md-2 mt-xl-0 text-md-center text-xl-left" style="font-size: 1.5rem;">{{ $title }}</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>