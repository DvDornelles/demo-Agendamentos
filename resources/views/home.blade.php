@extends('layouts.index')

@section('title', 'Agendamentos — Dornelles\'s Barber')

@php //provisório
$userPronoum = "o";
$userName = "Fulano";

$cuts = [
    [
        'name'=>'Buzz Cut'
    ],
    [
        'name'=>'Low Fade'
    ],
    [
        'name'=>'Moicano'
    ],
];

$userAppointments = [
    [   
        'status'=>'Marcado',
        'service'=>'Corte e acabamento',
        'date'=>'03/01/2027',
        'time'=>'18:00',
    ],
    [   
        'status'=>'Marcado',
        'service'=>'Corte e acabamento',
        'date'=>'03/01/2027',
        'time'=>'18:00',
    ],
    [   
        'status'=>'Marcado',
        'service'=>'Corte e acabamento',
        'date'=>'03/01/2027',
        'time'=>'18:00',
    ],
    [   
        'status'=>'Marcado',
        'service'=>'Corte e acabamento',
        'date'=>'03/01/2027',
        'time'=>'18:00',
    ],
    [   
        'status'=>'Marcado',
        'service'=>'Corte e acabamento',
        'date'=>'03/01/2027',
        'time'=>'18:00',
    ],
];
@endphp

@section('content')
    <h2>
        Bem vind{{ $userPronoum }}, {{ $userName }}!
    </h2>

    <fieldset>
        <legend><h3>Melhores cortes</h3></legend>
        <search>
            <form action="/search" method="get">
                <input type="search" name="q" placeholder="Digite o que procura...">
                <button type="submit">Buscar</button>
            </form>
        </search>
        <ul>
        @foreach ($cuts as $cut)    
            <li class="cut">
                <fieldset>
                    <img> 
                    <legend class="cut-name">{{ $cut['name'] }}</legend>
                </fieldset>
            </li>
        @endforeach
        </ul>
    </fieldset>

    <fieldset>
        <legend><h3>Seus horários</h3></legend>
        @php
            $total = count($userAppointments);
            if($total){
                if ($total == 1 ) {
                    $appointmentsMessage = "Você tem $total horário marcado";
                } else{
                    $appointmentsMessage = "Você tem $total horários marcados";
                }
            } else{
                $appointmentsMessage = "Você ainda não tem horários marcados...";
            }
        @endphp
        <span>{{ $appointmentsMessage }}</span>
        <ul>
        @foreach ($userAppointments as $userAppointment)
            <li>
                <fieldset>
                    <legend>{{ $userAppointment['status'] }}</legend>
                    <h4>{{ $userAppointment['service'] }}</h4>
                    <time datetime="{{ $userAppointment['date'] }}">{{ $userAppointment['date'] }}</time>
                    <time datetime="{{ $userAppointment['time'] }}">{{ $userAppointment['time'] }}</time>
                </fieldset>
            </li>
        @endforeach
        </ul>
    </fieldset>

    <button>Novo Agendamento</button>
@endsection