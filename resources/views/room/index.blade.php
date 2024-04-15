<div class="lounge-single">
    <p class="text-muted lounge-info__header">{{$resource->airport->name}} • {{$resource->terminal}} • {{$resource->location}} • {{$resource->schedule}}</p>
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
    <div class="lounge-info__credentials">
        @if(!empty($resource->phone))
            <div class="lounge-info__credentials-item lounge-info__credentials-item-phone">
                <img src="images/icons/phone.svg">
                <span>{{$resource->phone}}</span>
            </div>
        @endif
        @if(!empty($resource->organization->name))
            <div class="lounge-info__credentials-item">
                <img src="images/icons/biz-zone.svg">
                <span>{{$resource->organization->name}}</span>
            </div>
        @endif
    </div>
    @if(!empty($resource->description))
        <div class="lounge-info__description">
            <p>{{$resource->description}}</p>
        </div>
    @endif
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
