@extends('main.layouts.app')

@section('content')
    @include('main.components.hero', [
    'herossections' => $herossections])
    @include('main.components.delicious-items')
    @include('main.components.ourservices', [
    'servicesections' => $servicesections])
    @include('main.components.testimonial')
   
     @include('main.components.contact', [
    'contactlist' => $contactlist])

@endsection