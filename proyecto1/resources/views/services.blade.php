@extends('layouts.landing')

@section('title','Services')
@section('content')
    <h1>Services</h1>
    @component('_components.card')
        @slot('title', 'Service 1')
        @slot('contect', 'lorem ipsum dolor set aimet.')
    @endcomponent

    @component('_components.card')
        @slot('title', 'Service 2')
        @slot('contect', 'lorem ipsum dolor set aimet.')
    @endcomponent

    @component('_components.card')
        @slot('title', 'Service 3')
        @slot('contect', 'lorem ipsum dolor set aimet.')
    @endcomponent
@endsection
