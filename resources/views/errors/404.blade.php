@extends('errors.layout')

@section('code', '404')
@section('title', 'Page not found')
@section('message', 'The page you are looking for may have been moved or is no longer available. Please use the navigation or return to the homepage.')
@section('secondary')
    <a href="/business-activities" class="btn btn-outline text-stone-light"><span class="btn-label"><span>Business activities</span></span><span class="btn-chip" aria-hidden="true"><svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>
@endsection
