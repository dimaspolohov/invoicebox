@extends('base')
@section('content')
	<div class="loading hidden">
        <div id="loader"></div>
{{--		<div class='uil-ring-css' style='transform:scale(0.79);'>--}}
{{--			<div></div>--}}
{{--		</div>--}}
	</div>
	<div class="lounge-list">
		<p class="lounge-list__title text-muted" id="lounge-title">Закуски и напитки, удобные кресла и Wi-Fi — чтобы отдохнуть или поработать!</p>
		<div class="lounge-search" id="lounge-search">
			<form role="form" method="post" id="lounge-search-form">
				<input type="text" name="airport" id="search-field" placeholder="Название города или аэропорта">
				<button class="btn btn--yellow lounge__button">Поиск</button>
			</form>
		</div>
		<ul class="lounge-list__items" id="lounge-list">
			@include('room.items', ['resources' => []])
		</ul>
	</div>
@endsection
