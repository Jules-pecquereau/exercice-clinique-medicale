@extends('layouts.app')

@section('content')
<h1>Ordonnance #{{ $ordonnance->id }}</h1>
<p>Date: {{ $ordonnance->date }} — Patient: {{ $ordonnance->patient->nom }} {{ $ordonnance->patient->prenom }}</p>
<p>Praticien: Dr. {{ $praticien->nom }} {{ $praticien->prenom }}</p>

<ul>
@foreach($ordonnance->details as $it)
    <li>
        <strong>{{ $it->medicament->designation ?? $it->code_medicament }}</strong>
        @if($it->medicament && $it->medicament->laboratoire) <span class="text-muted">({{ $it->medicament->laboratoire }})</span> @endif
        @if($it->posologie) <br>Posologie: {{ $it->posologie }} @endif
    </li>
@endforeach
</ul>

<a class="btn btn-secondary" href="{{ route('ordonnances.pdf', ['praticien' => $praticien->id, 'ordonnance' => $ordonnance->id]) }}">Télécharger PDF</a>

@endsection
