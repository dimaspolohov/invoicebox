
@forelse($resources as $hall)
    <li class="lounge-list__item lounge">
        <div class="lounge__block">
            <p>{{$hall->airport->city->name}}</p>
            <p class="text-muted lounge__place">{{$hall->airport->name}} • {{$hall->terminal}} • {{$hall->location}} • {{$hall->schedule}}</p>
        </div>
        <div class="lounge__action">
            {{--<div class="lounge__logo">
                <img src="images/lounge-logo.svg" alt="Lounge logo">
            </div>--}}
            <button class="btn btn--yellow lounge__button" onclick="getInfo('{{$hall->code}}')" >Выбрать</button>
        </div>
    </li>
@empty
    <div>Залы не найдены</div>
@endforelse
