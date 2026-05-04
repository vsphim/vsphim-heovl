<a href="{{ $item['link'] }}" title="Xem thêm {{ $item['label'] }}"><h2 class="heading-2 mb-3">{{ $item['label'] }}</h2></a>
<div class="videos">
    @foreach ($item['data'] as $key => $movie)
        @include('themes::thememotchill.inc.sections_movies_item')
    @endforeach
</div>
<br>
<div class="text-center mb-3">
    <a class="button" href="{{ $item['link'] }}">Xem thêm {{ $item['label'] }}</a>
</div>
<div class="mb-10"></div>
