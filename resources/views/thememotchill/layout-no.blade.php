@extends('themes::layout')

@php
    $menu = \Vsphim\Core\Models\Menu::getTree();
    $tops = Cache::remember('site.movies.tops', setting('site_cache_ttl', 5 * 60), function () {
        $lists = preg_split('/[\n\r]+/', get_theme_option('hotest'));
        $data = [];
        foreach ($lists as $list) {
            if (trim($list)) {
                $list = explode('|', $list);
                [$label, $relation, $field, $val, $sortKey, $alg, $limit, $template] = array_merge($list, ['Phim hot', '', 'type', 'series', 'view_total', 'desc', 4, 'top_thumb']);
                try {
                    $data[] = [
                        'label' => $label,
                        'template' => $template,
                        'data' => \Vsphim\Core\Models\Movie::when($relation, function ($query) use ($relation, $field, $val) {
                            $query->whereHas($relation, function ($rel) use ($field, $val) {
                                $rel->where($field, $val);
                            });
                        })
                            ->when(!$relation, function ($query) use ($field, $val) {
                                $query->where($field, $val);
                            })
                            ->orderBy($sortKey, $alg)
                            ->limit($limit)
                            ->get(),
                    ];
                } catch (\Exception $e) {
                    # code
                }
            }
        }

        return $data;
    });
@endphp

@push('header')
    <meta name="theme-color" content="#ffffff">
    <link href="{{ asset('/themes/holy/css/app.css') }}" rel="stylesheet" />
    <link href="{{ asset('/themes/holy/css/theme.css') }}" rel="stylesheet" />

    <script type="text/javascript" src="{{ asset('/themes/holy/js/jquery.min.js') }}"></script>
@endpush

@section('body')
    <div class="absolute z-20 top-0 inset-x-0 flex justify-center overflow-hidden pointer-events-none" style="">
        <div class="w-[108rem] flex-none flex justify-end">
            <picture>
                <source srcset="/themes/holy/images/light.avif" type="image/avif">
                <img src="/themes/holy/images/light.png" alt="" class="w-[71.75rem] flex-none max-w-none dark:hidden">
            </picture>
            <picture>
                <source srcset="/themes/holy/images/dark.avif?v=2" type="image/avif">
                <img src="/themes/holy/images/dark.png?v=2" alt="" class="w-[90rem] flex-none max-w-none hidden dark:block">
            </picture>
        </div>
    </div>
    @include('themes::themeheovl.inc.nav')
    <div class="container mx-auto max-w-screen-2xl mt-3 px-3">
        @yield('content')
    </div>
    {!! get_theme_option('footer') !!}
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js" integrity="sha512-jNDtFf7qgU0eH/+Z42FG4fw3w7DM/9zbgNPe3wfJlCylVDTT3IgKW5r92Vy9IHa6U50vyMz5gRByIu4YIXFtaQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).ready(function() {
            $("img.lazy").lazyload({
                effect: "fadeIn"
            });
        });
    </script>
@endpush

@section('footer')
    @if (get_theme_option('ads_catfish'))
        {!! get_theme_option('ads_catfish') !!}
    @endif
    {!! setting('site_scripts_google_analytics') !!}
@endsection
