@extends('layouts.main')
@section('title', $event->title)
@section('content')
<div class="col-md-10 offset-md-1">
    <div class="row">
        <div class="col-md-6" id="image-container">
            <img src="/img/events/{{ $event->image }}" class="img-fluid" alt="{{ $event->title }}">
        </div>
        <div class="col-md-6" id="info-container">
            <h1>{{ $event->title }}</h1>
            <p class="event-city"><ion-icon name="location-outline"></ion-icon> {{ $event->city }}</p>
            <p class="event-date"><ion-icon name="calendar-outline"></ion-icon> {{ date('d/m/Y', strtotime($event->date)) }}</p>
            <p class="event-description"><ion-icon name="information-circle-outline"></ion-icon> {{ $event->description }}</p>
            <p class="event-participants"><ion-icon name="people-outline"></ion-icon> {{ count($event->users) }} Participantes</p>
            <p class="event-owner"><ion-icon name="star-outline"></ion-icon> Criado por:</p>
            <a href="#" class="btn btn-secondary" id="event-submit">Participar</a>
            <h3>O evento conta com:</h3>
            <ul id="item-list">
                @foreach($event->items as $item)
                <li><ion-icon name="play-outline"><span>{{ $item }}</span></ion-icon></li>
                @endforeach
            </ul>
        </div>
        <div class="col-md-12" id="description-container">
            <h3>Descrição</h3>
            <p class="event-description">{{ $event->description }}</p>
        </div>
    </div>
</div>
@endsection