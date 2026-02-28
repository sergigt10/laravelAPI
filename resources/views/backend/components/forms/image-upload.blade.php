@props([
    'mides' => '',
    'label_image' => '',
    'col' => 'col-lg-12',
    'num',
    'value' => '',
    'noEsborrar' => false,
])

@php
    $fieldName = 'imatge' . $num;
    $label = 'Imatge ' . $num;
    $imageDelete = 'del_img' . $num;
@endphp

<div class="form-group {{ $col }}">
    <div class="card">
        <div class="card-body">
            <h4 style="color:red">Pujar imatges en format: jpg, png, svg o gif</h4>
            @if ($mides)
                <br>
                <h4 style="color:red">Mides: {{ $mides }}</h4>
            @endif
            <br>
            <div class="form-row">
                <div class="form-group  {{ ( $value !== '' ) ? 'col-md-9' : 'col-md-12' }}">
                    <div class="form-group">
                        <label>{{ $label_image === '' ? $label : $label_image }} *:</label>
                        <input name="{{ $fieldName }}" type="file" class="file-upload-default">
                        <div class="input-group col-xs-12">
                            <input name="{{ $fieldName }}" type="text" class="form-control @error($fieldName) is-invalid @enderror file-upload-info" readonly="readonly" placeholder="{{ $label_image === '' ? $label : $label_image }}" value="">
                            <span class="input-group-append">
                                <button class="file-upload-browse btn btn-primary" type="button">Cercar {{ $label_image === '' ? $label : $label_image }}</button>
                            </span>
                        </div>
                        @error($fieldName)
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                @if ( $value )
                    <div class="form-group col-md-3 text-center">
                        <div class="form-check form-check-danger">
                            @if ( $fieldName !== 'imatge1' && $noEsborrar === true )
                                <input type="checkbox" class="form-check-input" name="{{ $imageDelete }}" value="1">
                                Esborrar {{ $fieldName }}?
                                <br><br>
                            @endif
                            <img src='{{ asset("/storage/$value") }}' alt="Institut de Vic" with=200 height=52>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
