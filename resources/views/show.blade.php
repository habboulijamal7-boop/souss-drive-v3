@extends('layout')
@section('title', $car->name.' | Souss Drive')
@section('content')
<section class="detail">
  <div>
    <img src="{{ $car->photo }}" alt="{{ $car->name }}">
    <h1>{{ $car->name }}</h1>
    <p>{{ $car->cat }}, {{ $car->year }}. {{ $car->trans }} gearbox, {{ $car->fuel }}, {{ $car->seats }} seats, air conditioning.</p>
  </div>
  <div class="panel">
  @if (session('ref'))
    <h2>Request received</h2><p>Your reference is <b>{{ session('ref') }}</b>. Keep it: our team will contact you to confirm.</p>
  @elseif (!$car->avail)
    <h2>Currently unavailable</h2><p><a href="{{ route('home') }}#fleet">See the other cars</a></p>
  @else
    <h2>{{ number_format($car->price) }} DH per day</h2>
    <form method="post" action="{{ route('cars.book', $car) }}" id="book" data-price="{{ $car->price }}">
      @csrf
      @if ($errors->any())<ul class="errors">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
      <ol class="steps"><li>Details</li><li>Extras</li><li>Confirm</li></ol>
      <fieldset>
      @foreach (['pickup'=>'Pick-up place','dropoff'=>'Return place'] as $n=>$l)
        <label>{{ $l }}<select name="{{ $n }}">@foreach ($places as $p)<option @selected(old($n, request($n))===$p)>{{ $p }}</option>@endforeach</select></label>
      @endforeach
      @foreach (['date_from'=>'Pick-up date','date_to'=>'Return date'] as $n=>$l)
        <label>{{ $l }}<input type="date" name="{{ $n }}" value="{{ old($n, request($n)) }}" required></label>
      @endforeach
        <button type="button" class="btn" data-next>Choose extras</button>
      </fieldset>
      <fieldset>
      @foreach ($extras as $key=>[$label,$cost])
        <label class="extra"><input type="checkbox" name="extras[]" value="{{ $key }}" data-extra="{{ $cost }}" @checked(in_array($key, old('extras', [])))> {{ $label }}, {{ $cost }} DH per day</label>
      @endforeach
        <button type="button" class="btn" data-next>Enter your details</button><button type="button" class="link" data-back>Back</button>
      </fieldset>
      <fieldset>
      @foreach (['full_name'=>['Full name','text'],'email'=>['Email','email'],'phone'=>['Phone','tel'],'license'=>['Driving licence number','text']] as $n=>[$l,$type])
        <label>{{ $l }}<input type="{{ $type }}" name="{{ $n }}" value="{{ old($n) }}" required></label>
      @endforeach
        <button class="btn">Request this car</button><button type="button" class="link" data-back>Back</button>
      </fieldset>
      <output id="total">Choose your dates to see the total.</output>
    </form>
  @endif
  </div>
</section>
@endsection
