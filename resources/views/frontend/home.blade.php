@extends('frontend.layouts.master')

@section('title')
    {{ __('levels.home') }} | {{ @settings()->name }}
@endsection

@section('content')  
    {{-- Hero / Banner --}}
    @include('frontend.section.banner')
    
    {{-- Services (if tenant) --}}
    @include('frontend.section.service')
    
    {{-- Why Choose Us --}}
    @include('frontend.section.why_courier')
    
    {{-- ✨ NEW: Three Panels --}}
    @include('frontend.section.panels')
    
    {{-- ✨ NEW: Features with Tabs --}}
    @include('frontend.section.features')
    
    {{-- Pricing / Plans --}}
    @if (tenant())
        @include('frontend.section.pricing')
    @else
        @include('frontend.section.plans')
    @endif
    
    {{-- ✨ NEW: Store Integrations --}}
    @include('frontend.section.integrations')
    
    {{-- ✨ NEW: Mobile Apps --}}
    @include('frontend.section.apps')
    
    {{-- Achievements --}}
    @include('frontend.section.achievement')
    
    {{-- Partners --}}
    @include('frontend.section.partner')
    
    {{-- Blogs --}}
    @include('frontend.section.blogs')
    
    {{-- ✨ NEW: Payment Gateways Strip --}}
    @include('frontend.section.payment_strip')
    
    {{-- ✨ NEW: Call To Action --}}
    @include('frontend.section.cta')
@endsection