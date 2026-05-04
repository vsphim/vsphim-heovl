@extends('themes::themeheovl.layout')

@php
    use Vsphim\Core\Models\Movie;
    use Vsphim\Core\Models\Category;

    $recommendations = Cache::remember('site.movies.recommendations', setting('site_cache_ttl', 5 * 60), function () {
        return Movie::where('is_recommended', true)
            ->limit(get_theme_option('recommendations_limit', 10))
            ->orderBy('updated_at', 'desc')
            ->get();
    });

    $data = Cache::remember('site.movies.latest', setting('site_cache_ttl', 5 * 60), function () {
        $lists = preg_split('/[\n\r]+/', get_theme_option('latest'));
        $data = [];
        foreach ($lists as $list) {
            if (trim($list)) {
                $list = explode('|', $list);
                [$label, $relation, $field, $val, $limit, $link, $template] = array_merge($list, ['Phim mới cập nhật', '', 'type', 'series', 8, '/', 'block_thumb']);
                try {
                    $data[] = [
                        'label' => $label,
                        'template' => $template,
                        'data' => Movie::when($relation, function ($query) use ($relation, $field, $val) {
                            $query->whereHas($relation, function ($rel) use ($field, $val) {
                                $rel->where($field, $val);
                            });
                        })
                            ->when(!$relation, function ($query) use ($field, $val) {
                                $query->where($field, $val);
                            })
                            ->limit($limit)
                            ->orderBy('updated_at', 'desc')
                            ->get(),
                        'link' => $link ?: '#',
                    ];
                } catch (\Exception $e) {
                }
            }
        }
        return $data;
    });

    $categories = Cache::remember('site.categories', setting('site_cache_ttl', 5 * 60), function () {
        return Category::limit(8)
            ->get();
    });

@endphp

@section('content')
<div class="ad-place ads--under-navbar">

</div>
<div class="heading-section">
    <h1 class="heading-1">{{$title}}</h1>
</div>
<div class="featured-list">
    <div class="featured-list__desktop">
        <h3 class="featured-list__desktop__heading">
            Thể loại
        </h3>
        <ul role="list" class="featured-list__desktop__list">
            @foreach ($categories as $index => $category)
            <li class="featured-list__desktop__list__item">
                <a href="{{$category->getUrl()}}" class="featured-list__desktop__list__item__image">
                    <img src="/themes/{{$index + 1}}.webp" alt="">
                </a>
                <a href="{{$category->getUrl()}}" class="featured-list__desktop__list__item__body">
                    <div class="flex-1 truncate pl-1 lg:pl-3 text-sm">
                        <h3 class="featured-list__desktop__list__item__title">
                            {{$category->name}}
                        </h3>
                        <p class="text-gray-500 text-xs">
                            {{ $category->movies->count() }} videos
                        </p>
                    </div>
                </a>
            </li>
            @endforeach
        </ul>
    </div>
</div>
<br>

@foreach ($data as $item)
    @include('themes::themeheovl.inc.sections_movies')
@endforeach
@endsection

@push('scripts')
@endpush
