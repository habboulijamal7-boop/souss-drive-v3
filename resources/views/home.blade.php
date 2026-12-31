@extends('layout')
@section('content')
<section class="hero">
  <div class="intro">
    <h1>Drive the coast.<br><em>Own the moment.</em></h1>
    <p>{{ $cars->count() }} cars in Agadir, at the airport and in Taghazout. Clear prices per day.</p>
  </div>
  <div class="stage" aria-hidden="true">
    <svg class="ride" viewBox="0 0 520 200">
      <path class="beam" d="M478 125L640 100v70z"/>
      <path fill="url(#paint)" d="M20 150v-35q5-18 45-22l75-10q55-45 135-45 75 0 120 52l75 14q28 8 30 30v16z"/>
      <path fill="#07122b" d="M165 82q45-30 100-29v34zM280 53q55 2 90 38l-90-3z"/>
      <path fill="#bff8ff" d="M462 108l30 8-3 10-30-4z"/>
      <g class="wheel" style="transform-origin:125px 150px"><circle cx="125" cy="150" r="36"/><path d="M125 122v56M97 150h56M105 130l40 40M145 130l-40 40"/></g>
      <g class="wheel" style="transform-origin:397px 150px"><circle cx="397" cy="150" r="36"/><path d="M397 122v56M369 150h56M377 130l40 40M417 130l-40 40"/></g>
      <defs><linearGradient id="paint" x1="0" x2="1"><stop stop-color="#0a5cff"/><stop offset="1" stop-color="#14e0d6"/></linearGradient></defs>
    </svg>
    <div class="road"></div>
  </div>
</section>
<form class="ticket" id="trip">
  @foreach (['pickup'=>'Pick-up place','dropoff'=>'Return place'] as $n=>$l)
    <label>{{ $l }}<select name="{{ $n }}">@foreach ($places as $p)<option>{{ $p }}</option>@endforeach</select></label>
  @endforeach
  <label>Pick-up date<input type="date" name="from"></label>
  <label>Return date<input type="date" name="to"></label>
  <button class="btn">Search cars</button>
</form>
<section class="fleet" id="fleet">
  <h2>Choose your ride</h2>
  <div class="chips">
    <label><input type="radio" name="cat" value="" form="trip" checked><span>All cars</span></label>
    @foreach ($cars->pluck('cat')->unique() as $c)<label><input type="radio" name="cat" value="{{ $c }}" form="trip"><span>{{ $c }}</span></label>@endforeach
    <select name="trans" form="trip" aria-label="Gearbox"><option value="">Any gearbox</option><option>Automatic</option><option>Manual</option></select>
    <input type="number" name="max" form="trip" min="0" step="50" placeholder="Max DH / day" aria-label="Maximum price per day">
  </div>
  <div class="grid">
  @foreach ($cars as $car)
    <a class="car" href="{{ route('cars.show', $car) }}" data-cat="{{ $car->cat }}" data-trans="{{ $car->trans }}" data-price="{{ $car->price }}">
      <figure><img src="{{ $car->photo }}" alt="{{ $car->name }}" loading="lazy"></figure>
      <div><h3>{{ $car->name }}</h3><strong>{{ number_format($car->price) }} DH<small> / day</small></strong></div>
      <p>{{ $car->trans }}, {{ $car->fuel }}, {{ $car->seats }} seats{{ $car->avail ? '' : '. Currently unavailable' }}</p>
      <span class="btn">View details</span>
    </a>
  @endforeach
  </div>
  <p id="empty" hidden>No car matches. Raise the price or choose “All cars”.</p>
</section>
<section class="why">
  <div><h3>Fast booking</h3><p>Three short steps, no account.</p></div>
  <div><h3>No hidden fees</h3><p>The total shows before you send.</p></div>
  <div><h3>Airport pick-up</h3><p>Collect your car at Al Massira.</p></div>
</section>
@endsection
