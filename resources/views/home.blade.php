@extends('layouts.app')

@section('title', 'Home')
@section('content')
        <!-- Masthead-->
@include('layouts.partials.header')


        <!-- About-->

@include('layouts.partials.about')

       <!-- Services Section -->

@include('layouts.partials.services')

<!-- Portfolio Section -->

@include('layouts.partials.portfolio')

<!-- Interactive CSS -->


 <!-- Testimonial Section -->
@include('layouts.partials.testimonials')

<!-- Blog Section -->


@include('layouts.partials.blog')

        <!-- Contact-->
     @include('layouts.partials.contact')

@endsection
