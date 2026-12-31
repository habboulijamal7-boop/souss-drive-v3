<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Car extends Model {
    protected $guarded = []; public $timestamps = false;
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function getNameAttribute() { return "{$this->brand} {$this->model}"; }
    public function getSearchAttribute() { return str_replace(['Classe C','Série 3'], ['C-Class W206','3 Series G20'], $this->name); }
    public function getPhotoAttribute() {
        $p = "img/cars/{$this->slug}.jpg";
        return asset(file_exists(public_path($p)) ? $p : 'img/car.svg');
    }
}
