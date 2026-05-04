@extends('themes::themeheovl.layout-no')

@section('content')
<div class="ad-place ads--under-navbar mb-3">
</div>
<div class="px-0 py-5 sm:py-6">
    <h1 class="heading-1">
        {{ $section_name }}
    </h1>
    <div class="mt-2 max-w-xl text-sm text-gray-500">
        <p>Nhập một từ khóa bất kì để tìm kiếm!</p>
    </div>
    <form class="mt-5 sm:flex sm:items-center" action="/search">
        <div class="w-full sm:max-w-xs">
            <input type="text" name="search" id="keywords" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Từ khóa...">
        </div>
        <button type="submit" class="button">
            Tìm kiếm
        </button>
    </form>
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
