@extends('base')
@section('content')
<div class="lounge-list">
	<p class="lounge-list__title text-muted">Закуски и напитки, удобные кресла и Wi-Fi — чтобы отдохнуть или поработать!</p>

	<ul class="lounge-list__items">
		@foreach($halls as $hall):
			<li class="lounge-list__item lounge">
				<div class="lounge__block">
					<p>Санкт-Петербург, 12 февраля</p>
					<p class="text-muted lounge__place">Pulkovo</p>
				</div>
				<div class="lounge__action">
					<div class="lounge__logo">
						<img src="images/lounge-logo.svg" alt="Lounge logo">
					</div>
					<button class="btn btn--yellow lounge__button">Выбрать</button>
				</div>
			</li>
		@endforeach
	</ul>
</div>
@endsection