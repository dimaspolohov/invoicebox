@extends('base')
@section('content')
    <div class="lounge-success">
        <div class="lounge-success__info">
            <div class="lounge-success__message">
                <p class="lounge-success__message-text">Визит в бизнес-зал <br>успешно оплачен</p>
                <img class="lounge-success__message-bg" src="/images/success.png" alt="">
            </div>
            <div class="lounge-success__notification" style="background-color: #E9FFF1;">
                <p class="lounge-success__notification-title">Приглашения оформляются</p>
                <p class="lounge-success__notification-text">
                    Отправили информацию об оплате на указанный вами email.<br/>
                    Скачайте приглашение прямо сейчас, нажав на кнопку ниже
                </p>
            </div>
            <div class="lounge-success__notification d-flex" style="background-color: #F7F7F8;">
                <img class="lounge-success__notification-icon" src="/images/success.svg" alt="">
                <p class="lounge-success__notification-title">Приглашения оформляются</p>
            </div>
        </div>
        <form method="get" action="{{route('order.get', ['orderId' => $order->id])}}">
            <button class="btn btn--yellow lounge-success__button" type="submit">Скачать приглашение</button>
        </form>

    </div>
@endsection