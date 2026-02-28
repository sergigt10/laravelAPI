@extends('backend.layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('backend/vendors/summernote/dist/summernote-bs4.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/vendors/css/vendor.bundle.addons.css') }}">
@endsection

@section('content')

    <div class="main-panel">        
        <div class="content-wrapper">
            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h2><i class="mdi mdi-newspaper"></i> Inserir notícia</h2>
                            <p> * Camps obligatoris </p>
                            <br>
                            <form class="forms-sample" method="POST" action="{{ route('backend.noticies.store') }}" enctype="multipart/form-data" novalidate>
                                @csrf
                                
                                <x-backend.form-errors />

                                <div class="row">
                                    @foreach ($languages as $lang)
                                        <x-forms.input 
                                            :lang="$lang" 
                                            col="col-md-4" 
                                        />
                                    @endforeach
                                </div>

                                @foreach ($languages as $lang)
                                    <x-forms.textarea 
                                        :lang="$lang" 
                                    />
                                @endforeach

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="categoria">Categoria *</label>
                                            <select id="categoria" name="categoria" class="form-control @error('categoria') is-invalid @enderror">
                                                <option value="general" {{ old('categoria') == "general" ? 'selected' : '' }}>General</option>
                                                <option value="temps" {{ old('categoria') == "temps" ? 'selected' : '' }}>Temps</option>
                                                <option value="esports" {{ old('categoria') == "esports" ? 'selected' : '' }}>Esports</option>
                                                <option value="política" {{ old('categoria') == "política" ? 'selected' : '' }}>Política</option>
                                            </select>
                                            @error('categoria') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Data *</label>
                                            <input type="date" name="dia" class="form-control @error('dia') is-invalid @enderror" value="{{ old('dia', date('Y-m-d')) }}">
                                            @error('dia') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="actiu">Actiu *</label>
                                            <select id="actiu" name="actiu" class="form-control @error('actiu') is-invalid @enderror">
                                                <option value="1" {{ old('actiu') == "1" ? 'selected' : '' }}>Si</option>
                                                <option value="0" {{ old('actiu') == "0" ? 'selected' : '' }}>No</option>
                                            </select>
                                            @error('actiu') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row grid-margin">
                                    @foreach ($images as $image)
                                        <x-forms.image-upload
                                            :mides="$imageManager->getMidesString('imatge' . $image['num'])"  
                                            col="col-lg-12" 
                                            num="{{ $image['num'] }}" 
                                        />
                                    @endforeach
                                </div>

                                <button type="submit" class="btn btn-primary mr-2">Guardar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @section('scripts')
        <script src="{{ asset('backend/vendors/summernote/dist/summernote-bs4.min.js') }}"></script>
        <script src="{{ asset('backend/js/editorDemo.js') }}"></script>
        <script src="{{ asset('backend/js/file-upload.js') }}"></script>
        <script src="{{ asset('backend/js/select2.min.js') }}"></script>
        <script src="{{ asset('backend/js/select2.js') }}"></script>
    @endsection

@endsection