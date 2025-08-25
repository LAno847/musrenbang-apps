@extends('layouts.app')
@section('content')
    @include('layouts.partials.landingpage.header')
    @yield('page-content')
    @include('layouts.partials.landingpage.footer')
@endsection