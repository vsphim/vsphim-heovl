<div class="videos__box-wrapper">
    <div class="video-box">
        <div class="tracking-wide">
            <div class="video-box__thumbnail">
                <div class="video-box__tag">
                    <span class="video-box__tag__label">
                        {{$movie->regions->first()->name}}
                    </span>
                </div>
                <a href="{{$movie->getUrl()}}" title="{{$movie->name}}" class="video-box__thumbnail__link">
                    <img class="lazy"
                        data-original="{{$movie->getThumbUrl()}}"
                        title="{{$movie->name}}"
                        alt="{{$movie->name}}" />

                    <div class="video-box__statistics">
                        <div class="grid grid-cols-2">
                            <div class="text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <small class="inline text-xs">
                                    {{$movie->view_total}}
                                </small>
                            </div>
                            <div class="text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path>
                                </svg>
                                <small class="inline text-xs">0</small>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="py-2 mt-0">
                <a href="{{$movie->getUrl()}}" title="{{$movie->name}}">
                    <h3 class="video-box__heading">
                        {{$movie->name}}
                    </h3>
                </a>
            </div>
        </div>
    </div>
</div>
