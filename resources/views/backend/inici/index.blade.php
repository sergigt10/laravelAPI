@extends('backend.layouts.app')

@section('content')
    <div class="main-panel inici-backend">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-md-12 grid-margin">

                    @if (session('estat'))
                        <div class="alert alert-success"><b>{{ session('estat') }}</b></div>
                        <br>
                    @endif
                    
                    <div class="row">
                        <x-backend.dashboard-card :url="route('backend.noticies.index')" icon="mdi-newspaper" title="Noticies" />
                    </div>
                </div>
            </div>      
        </div>
@endsection