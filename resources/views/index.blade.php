@extends('layouts.main')

@section('title', 'VesaHome')

@section('content')


    {{-- ============================
        HERO / BANNER
    ============================= --}}
    @include('frontend.partials.dashboard._banner')


    {{-- ============================
        PRODUCT CATEGORIES
    ============================= --}}
    @include('frontend.partials.dashboard._product_category')


    {{-- ============================
        NEW PRODUCTS
    ============================= --}}
    @include('frontend.partials.dashboard._new_product')


    {{-- ============================
        WHY CHOOSE US
    ============================= --}}
    @include('frontend.partials.dashboard._chose')


    {{-- ============================
        FEATURED PRODUCTS
    ============================= --}}
    @include('frontend.partials.dashboard._featured_product')


    {{-- ============================
        BLOGS
    ============================= --}}
    @include('frontend.partials.dashboard._blogs')


    {{-- ============================
        PARTNERS
    ============================= --}}
    @include('frontend.partials.dashboard._parteners')


    {{-- ============================
        QUICK VIEW POPUP
    ============================= --}}
    @include('includes.Home.popup')

@endsection
