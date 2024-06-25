<div class="lounge-single">
    <p class="text-muted lounge-info__header">
        @include('components.details')
    </p>
    <div class="lounge-single__info">
        <div class="lounge-single__photo {{empty($resource->features) ? 'full' : ''}}">
            <div class="owl-carousel owl-theme">
                @foreach($resource->getMedia() as $media)
                    <img src="{{$media->path}}">
                @endforeach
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
                        <img src="images/icons/company.svg">
                        <span>{{$resource->organization->name}}</span>
                    </div>
                @endif
            </div>
        </div>
        @if(!empty($resource->features))
            <ul class="lounge-single__list">
                @foreach($resource->features as $feature)
                    <li class="lounge-single__list-item">
                        <img src="images/icons/{{$feature}}.svg" alt="{{$features[$feature]}}">
                        <span>{{$features[$feature]}}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    @if(!empty($resource->description))
        <div class="lounge-info__description collapsed-content" id="content">
            {!! $resource->description !!}
        </div>
        <div class="show-more" id="toggleButton">Показать полностью</div>
    @endif

    <div class="lounge-price__item">
        <div class="lounge-single__price">
            <span class="lounge-single__price-text">{{$request->underName}}</span>
            <span class="lounge-single__price-number">{{number_format($order->total, 2, ',', '')}} ₽</span>
        </div>
        @if($order->total == 0)
            <span class="resource-error">Данный зал не может быть добавлен в заказ, по причине нулевой цены.</span>
        @endif
        <div class="lounge-submit_buttons">
            <button class="btn btn--yellow lounge-single__submit back-button" onclick="backToList()">К списку залов</button>
            <button class="btn btn--yellow lounge-single__submit" {{$order->total == 0 ? 'disabled' : ''}} onclick="createOrder('{{$resource->id}}', '{{$resource->airport->code}}')">Добавить в заказ</button>
        </div>

    </div>
</div>
