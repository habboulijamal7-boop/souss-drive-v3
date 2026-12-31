<?php
namespace App\Http\Controllers;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SiteController extends Controller
{
    const PLACES = ['Agadir centre', 'Al Massira Airport (AGA)', 'Taghazout'];

    const EXTRAS = ['gps' => ['GPS navigation', 50], 'seat' => ['Child seat', 40], 'driver' => ['Additional driver', 80]];

    public function home() {
        return view('home', ['cars' => Car::orderByDesc('pop')->get(), 'places' => self::PLACES]);
    }
    public function show(Car $car) {
        return view('show', ['car' => $car, 'places' => self::PLACES, 'extras' => self::EXTRAS]);
    }
    public function book(Request $r, Car $car) {
        $today = today('Africa/Casablanca')->toDateString();
        $data = $r->validate([
            'pickup' => ['required', Rule::in(self::PLACES)], 'dropoff' => ['required', Rule::in(self::PLACES)],
            'date_from' => "required|date_format:Y-m-d|after_or_equal:$today",
            'extras' => 'array', 'extras.*' => Rule::in(array_keys(self::EXTRAS)),
            'date_to' => 'required|date_format:Y-m-d|after:date_from',
            'full_name' => 'required|string|min:3|max:100', 'email' => 'required|email|max:150',
            'phone' => ['required', 'regex:/^[+\d][\d\s]{7,19}$/'], 'license' => 'required|string|min:5|max:40',
        ]);
        $ref = DB::transaction(function () use ($car, $data) {
            $car = Car::lockForUpdate()->findOrFail($car->id);
            $busy = $car->reservations()->where('status', '!=', 'cancelled')
                ->where('date_from', '<', $data['date_to'])->where('date_to', '>', $data['date_from'])->exists();
            if (!$car->avail || $busy) {
                throw ValidationException::withMessages(['date_from' => 'This car is not available for these dates. Try other dates or another car.']);
            }
            $days = (int) Carbon::parse($data['date_from'])->diffInDays($data['date_to']);
            $ref = 'SDL-'.Str::upper(Str::random(8));
            $chosen = array_unique($data['extras'] ?? []);
            $perDay = $car->price;
            foreach ($chosen as $x) $perDay += self::EXTRAS[$x][1];
            $car->reservations()->create(array_merge($data, ['extras' => implode(',', $chosen), 'ref' => $ref, 'total' => $days * $perDay]));
            return $ref;
        });
        return redirect()->route('cars.show', $car)->with('ref', $ref);
    }
}
