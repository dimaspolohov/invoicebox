
@forelse($resources as $resource)
    <li class="lounge-list__item lounge">
        <div class="lounge__block">
            <p>{{$resource->airport->city->name}}</p>
            <p class="text-muted lounge__place">{{$resource->airport->name}} • {{$resource->terminal}} • {{$resource->location}} • {{$resource->schedule}}</p>
        </div>
        <div class="lounge__action">
            {{--<div class="lounge__logo">
                <img src="images/lounge-logo.svg" alt="Lounge logo">
            </div>--}}
            <button class="btn btn--yellow lounge__button" onclick="getInfo('{{$resource->code}}', '{{$resource->id}}', '{{$resource->airport->code}}')" >Выбрать</button>
        </div>
    </li>
@empty
    <div>Залы не найдены</div>
@endforelse
