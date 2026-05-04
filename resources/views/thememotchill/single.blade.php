@extends('themes::themeheovl.layout')

@push('header')
@endpush

@php
    $watchUrl = '#';
@endphp

@section('content')
<div class="ad-place ads--under-navbar">
</div>
<div id="detail-page">
    <nav aria-label="Breadcrumb" class="flex">
        <ol class="breadcrumb">
            <li class="breadcrumb__item">
                <div class="flex items-center">
                    <a href="/" class="breadcrumb__item__link">
                        <svg class="flex-shrink-0 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                    </a>
                </div>
            </li>
            <li class="breadcrumb__item">
                <div class="flex items-center">
                    <svg class="flex-shrink-0 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <a href="{{$currentMovie->getUrl()}}" class="breadcrumb__item__link">
                        {{$currentMovie->name}}
                    </a>
                </div>
            </li>
        </ol>
    </nav>
    <div class="mt-3">
        <div id="pembed" class=" video-player video-player--x"></div>
        <div class="media-wrapper">
            <div class="file-wrapper">
                <div class="cdn-selector-wrapper">
                    @foreach ($currentMovie->episodes->where('slug', $episode->slug)->where('server', $episode->server) as $server)
                        <button onclick="chooseStreamingServer(this)" class="pu-link button video-player__cdn-selector-button set-player-source" data-id="{{ $server->id }}" data-link="{{ $server->link }}" data-type="{{ $server->type }}">
                            Server {{ $loop->index + 1 }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="detail-page__heading">
        <div class="pt-3 lg:col-span-2">
            <h1 class="heading-1 mb-0">{{$currentMovie->name}}</h1>
        </div>
        <div class="mt-4">
            <div class="grid grid-cols-2">
                <div class="pt-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <small class="inline text-sm">{{$currentMovie->view_total}}</small>
                </div>
            </div>
        </div>
    </div>
    <div class="detail-page__information mb-5">
        <div>
            <article class="detail-page__information__content"><p>{!! $currentMovie->content !!}</p></article>
            <div class="featured-list">
                <div class="featured-list__desktop">
                    <h3 class="featured-list__desktop__heading">
                        Thể loại
                    </h3>
                    <ul class="featured-list__desktop__list">
                        {!! $currentMovie->categories->map(function ($category) {
                            return '<li class="featured-list__desktop__list__item"> <a class="featured-list__desktop__list__item__image" href="' .
                                $category->getUrl() .
                                '" title="Phim ' .
                                $category->name .
                                ' rel="category tag""><img src="/themes/default.png" alt=""></a><a class="featured-list__desktop__list__item__body" href="' .
                                $category->getUrl() .
                                '" title="Phim ' .
                                $category->name .
                                ' rel="category tag""><div class="flex-1 truncate pl-1 lg:pl-3 text-sm"><h3 class="featured-list__desktop__list__item__title">' .
                                $category->name .
                                '</h3></div></a></li>';
                        })->implode(' ') !!}
                    </ul>
                </div>
            </div>

            <div class="mt-3">
                <div class="featured-list">
                    <div class="featured-list__desktop">
                        <h3 class="featured-list__desktop__heading">
                            Tags
                        </h3>
                        <ul class="featured-list__desktop__list">
                            {!! $currentMovie->tags->map(function ($tag) {
                                return '<li class="featured-list__desktop__list__item"> <a class="featured-list__desktop__list__item__image" href="' .
                                    $tag->getUrl() .
                                    '" title="Phim ' .
                                    $tag->name .
                                    ' rel="category tag""><img src="/themes/default.png" alt=""></a><a class="featured-list__desktop__list__item__body" href="' .
                                    $tag->getUrl() .
                                    '" title="Phim ' .
                                    $tag->name .
                                    ' rel="category tag""><div class="flex-1 truncate pl-1 lg:pl-3 text-sm"><h3 class="featured-list__desktop__list__item__title">' .
                                    $tag->name .
                                    '</h3></div></a></li>';
                            })->implode(' ') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <h3 class="heading-2 my-5">Xem thêm:</h3>
    <div>
        <div class="videos">
            @foreach ($movie_related->take(8) as $movie)
            @include('themes::themeheovl.inc.sections_movies_item')
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="/themes/holy/player/js/p2p-media-loader-core.min.js"></script>
<script src="/themes/holy/player/js/p2p-media-loader-hlsjs.min.js"></script>
<script src="/js/jwplayer-8.9.3.js"></script>
<script src="/js/hls.min.js"></script>
<script src="/js/jwplayer.hlsjs.min.js"></script>
<script>
    var episode_id = {{ $episode->id }};
    const wrapper = document.getElementById('pembed');
    const vastAds = "{{ Setting::get('jwplayer_advertising_file') }}";

    function chooseStreamingServer(el) {
        const type = el.dataset.type;
        const link = el.dataset.link.replace(/^http:\/\//i, 'https://');
        const id = el.dataset.id;

        const newUrl =
            location.protocol +
            "//" +
            location.host +
            location.pathname.replace(`-${episode_id}`, `-${id}`);

        history.pushState({
            path: newUrl
        }, "", newUrl);
        episode_id = id;


        Array.from(document.getElementsByClassName('pu-link')).forEach(server => {
            server.classList.remove('video-player__cdn-selector-button--active');
        })
        el.classList.add('video-player__cdn-selector-button--active');

        renderPlayer(type, link, id);
    }

    function renderPlayer(type, link, id) {
        if (type == 'embed') {
            if (vastAds) {
                wrapper.innerHTML = `<div id="fake_jwplayer" style="height: 100%"></div>`;
                const fake_player = jwplayer("fake_jwplayer");
                const objSetupFake = {
                    key: "{{ Setting::get('jwplayer_license') }}",
                    aspectratio: "16:9",
                    width: "100%",
                    height: "100%",
                    file: "/themes/holy/player/1s_blank.mp4",
                    volume: 100,
                    mute: false,
                    autostart: true,
                    advertising: {
                        tag: "{{ Setting::get('jwplayer_advertising_file') }}",
                        client: "vast",
                        vpaidmode: "insecure",
                        skipoffset: {{ (int) Setting::get('jwplayer_advertising_skipoffset') ?: 5 }}, // Bỏ qua quảng cáo trong vòng 5 giây
                        skipmessage: "Bỏ qua sau xx giây",
                        skiptext: "Bỏ qua"
                    }
                };
                fake_player.setup(objSetupFake);
                fake_player.on('complete', function(event) {
                    $("#fake_jwplayer").remove();
                    wrapper.innerHTML =
                        `<iframe src="${link}" frameborder="0" scrolling="no" allowfullscreen="" allow='autoplay'></iframe>`
                    fake_player.remove();
                });

                fake_player.on('adSkipped', function(event) {
                    $("#fake_jwplayer").remove();
                    wrapper.innerHTML =
                        `<iframe src="${link}" frameborder="0" scrolling="no" allowfullscreen="" allow='autoplay'></iframe>`
                    fake_player.remove();
                });

                fake_player.on('adComplete', function(event) {
                    $("#fake_jwplayer").remove();
                    wrapper.innerHTML =
                        `<iframe src="${link}" frameborder="0" scrolling="no" allowfullscreen="" allow='autoplay'></iframe>`
                    fake_player.remove();
                });
            } else {
                if (wrapper) {
                    wrapper.innerHTML =
                        `<iframe src="${link}" frameborder="0" scrolling="no" allowfullscreen="" allow='autoplay'></iframe>`
                }
            }
            return;
        }

        if (type == 'm3u8' || type == 'mp4') {
            wrapper.innerHTML = `<div id="jwplayer"></div>`;
            const player = jwplayer("jwplayer");
            const objSetup = {
                key: "{{ Setting::get('jwplayer_license') }}",
                aspectratio: "16:9",
                width: "100%",
                height: "100%",
                image: "{{ $currentMovie->getPosterUrl() }}",
                file: link,
                playbackRateControls: true,
                playbackRates: [0.25, 0.75, 1, 1.25],
                sharing: {
                    sites: [
                        "reddit",
                        "facebook",
                        "twitter",
                        "googleplus",
                        "email",
                        "linkedin",
                    ],
                },
                volume: 100,
                mute: false,
                autostart: true,
                logo: {
                    file: "{{ Setting::get('jwplayer_logo_file') }}",
                    link: "{{ Setting::get('jwplayer_logo_link') }}",
                    position: "{{ Setting::get('jwplayer_logo_position') }}",
                },
                advertising: {
                    tag: "{{ Setting::get('jwplayer_advertising_file') }}",
                    client: "vast",
                    vpaidmode: "insecure",
                    skipoffset: {{ (int) Setting::get('jwplayer_advertising_skipoffset') ?: 5 }}, // Bỏ qua quảng cáo trong vòng 5 giây
                    skipmessage: "Bỏ qua sau xx giây",
                    skiptext: "Bỏ qua"
                }
            };

            if (type == 'm3u8') {
                const segments_in_queue = 50;

                var engine_config = {
                    debug: !1,
                    segments: {
                        forwardSegmentCount: 50,
                    },
                    loader: {
                        cachedSegmentExpiration: 864e5,
                        cachedSegmentsCount: 1e3,
                        requiredSegmentsPriority: segments_in_queue,
                        httpDownloadMaxPriority: 9,
                        httpDownloadProbability: 0.06,
                        httpDownloadProbabilityInterval: 1e3,
                        httpDownloadProbabilitySkipIfNoPeers: !0,
                        p2pDownloadMaxPriority: 50,
                        httpFailedSegmentTimeout: 500,
                        simultaneousP2PDownloads: 20,
                        simultaneousHttpDownloads: 2,
                        // httpDownloadInitialTimeout: 12e4,
                        // httpDownloadInitialTimeoutPerSegment: 17e3,
                        httpDownloadInitialTimeout: 0,
                        httpDownloadInitialTimeoutPerSegment: 17e3,
                        httpUseRanges: !0,
                        maxBufferLength: 300,
                        // useP2P: false,
                    },
                };
                if (Hls.isSupported() && p2pml.hlsjs.Engine.isSupported()) {
                    var engine = new p2pml.hlsjs.Engine(engine_config);
                    player.setup(objSetup);
                    jwplayer_hls_provider.attach();
                    p2pml.hlsjs.initJwPlayer(player, {
                        liveSyncDurationCount: segments_in_queue, // To have at least 7 segments in queue
                        maxBufferLength: 300,
                        loader: engine.createLoaderClass(),
                    });
                } else {
                    player.setup(objSetup);
                }
            } else {
                player.setup(objSetup);
            }


            const resumeData = 'OPCMS-PlayerPosition-' + id;
            player.on('ready', function() {
                if (typeof(Storage) !== 'undefined') {
                    if (localStorage[resumeData] == '' || localStorage[resumeData] == 'undefined') {
                        var currentPosition = 0;
                    } else {
                        if (localStorage[resumeData] == "null") {
                            localStorage[resumeData] = 0;
                        } else {
                            var currentPosition = localStorage[resumeData];
                        }
                    }
                    player.once('play', function() {
                        console.log('Checking position cookie!');
                        console.log(Math.abs(player.getDuration() - currentPosition));
                        if (currentPosition > 180 && Math.abs(player.getDuration() - currentPosition) >
                            5) {
                            player.seek(currentPosition);
                        }
                    });
                    window.onunload = function() {
                        localStorage[resumeData] = player.getPosition();
                    }
                } else {
                    console.log('Your browser is too old!');
                }
            });

            player.on('complete', function() {
                if (typeof(Storage) !== 'undefined') {
                    localStorage.removeItem(resumeData);
                } else {
                    console.log('Your browser is too old!');
                }
            })

            function formatSeconds(seconds) {
                var date = new Date(1970, 0, 1);
                date.setSeconds(seconds);
                return date.toTimeString().replace(/.*(\d{2}:\d{2}:\d{2}).*/, "$1");
            }
        }
    }
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const episode = '{{ $episode->id }}';
        let playing = document.querySelector(`[data-id="${episode}"]`);
        if (playing) {
            playing.click();
            return;
        }

        const servers = document.getElementsByClassName('pu-link');
        if (servers[0]) {
            servers[0].click();
        }
    });
</script>
    {!! setting('site_scripts_facebook_sdk') !!}
@endpush
