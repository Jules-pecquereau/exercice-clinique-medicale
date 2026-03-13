<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Ordonnance {{ $ordonnance->id }}</title>
  <style>
    body{font-family: DejaVu Sans, sans-serif}
  </style>
</head>
<body>
  <h2>Ordonnance #{{ $ordonnance->id }}</h2>
  <p>Praticien: Dr. {{ $praticien->nom }} {{ $praticien->prenom }}</p>
  <p>Patient: {{ $ordonnance->patient->nom }} {{ $ordonnance->patient->prenom }}</p>
  <p>Date: {{ $ordonnance->date }}</p>
  <hr>
  <ul>
    @foreach($ordonnance->details as $it)
      <li>
        <b>{{ $it->medicament->designation ?? $it->code_medicament }}</b>
        <br>
        <i>Posologie: {{ $it->posologie ?? '-' }}</i>
      </li>
    @endforeach
  </ul>
</body>
</html>
