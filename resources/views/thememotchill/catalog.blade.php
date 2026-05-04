@extends('themes::themeheovl.layout')

@push('header')
@endpush

@section('content')
<div class="ad-place ads--under-navbar">
</div>
<div class="heading-section">
    <h1 class="heading-1">{{ $section_name }}</h1>

    <p>{{ $section_name }}</p>
</div>
<div class="videos">
    @foreach ($data as $key => $movie)
        @include('themes::themeheovl.inc.sections_movies_item')
    @endforeach
</div>
<div class="pagination-container">
    {{ $data->appends(request()->all())->links('themes::themeheovl.inc.pagination') }}
</div>
<div class="text-center">
    {{$data->total()}} videos
</div>
@endsection

@push('scripts')
@endpush
