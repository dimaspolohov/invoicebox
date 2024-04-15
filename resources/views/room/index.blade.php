<div class="lounge-single">
    <div class="lounge-single__info">
        <div class="lounge-single__photo owl-carousel owl-theme">
            @foreach($resource->getMedia() as $media)
                <img src="{{$media->path}}">
            @endforeach
        </div>
        <ul class="lounge-single__list">
            @forelse($resource->features as $feature)
            <li class="lounge-single__list-item">
                <img src="images/icons/{{$feature}}.svg" alt="{{$features[$feature]}}">
                <span>{{$features[$feature]}}</span>
            </li>
            @empty
                {{--<div>Залы не найдены</div>--}}
            @endforelse
        </ul>
    </div>
    @foreach($resource->getRates() as $rate)
        @foreach($rate->costs as $cost)
            <div class="lounge-price__item">
                <div class="lounge-single__price">
                    <span class="lounge-single__price-text">{{$cost['category']}}</span>
                    <span class="lounge-single__price-number">{{$cost['value']}} ₽</span>
                </div>
                <div class="lounge-submit_buttons">
                    @if($loop->last)
                        <button class="btn btn--yellow lounge-single__submit back-button" onclick="backToList()">Вернуться к списку залов</button>
                    @endif
                    <button class="btn btn--yellow lounge-single__submit">Добавить в заказ</button>
                </div>

            </div>
        @endforeach
    @endforeach
</div>
