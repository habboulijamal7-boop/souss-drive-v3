<?php
namespace Database\Seeders;
use App\Models\Car;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        foreach ([
            ['bmw-serie-3','BMW','Série 3','Premium',800,'Automatic','Diesel',9,2024,1],
            ['mercedes-classe-c','Mercedes-Benz','Classe C','Premium',900,'Automatic','Diesel',10,2024,1],
            ['dacia-logan','Dacia','Logan','Economy',250,'Manual','Diesel',8,2023,1],
            ['renault-clio-5','Renault','Clio V','Economy',350,'Manual','Petrol',7,2024,1],
            ['vw-golf-8','Volkswagen','Golf VIII','Compact',500,'Automatic','Petrol',6,2024,1],
            ['range-rover-evoque','Land Rover','Range Rover Evoque','SUV',1200,'Automatic','Diesel',9,2025,1],
            ['audi-a6','Audi','A6','Premium',750,'Automatic','Diesel',7,2023,1],
            ['hyundai-tucson','Hyundai','Tucson','SUV',600,'Automatic','Diesel',5,2024,0],
            ['bmw-m4','BMW','M4 Competition','Sport',1800,'Automatic','Petrol',8,2024,1],
            ['amg-c63','Mercedes-AMG','C63','Sport',1900,'Automatic','Petrol',8,2023,1],
            ['range-rover-sport','Land Rover','Range Rover Sport','SUV',2000,'Automatic','Diesel',8,2025,1],
            ['porsche-911','Porsche','911 Carrera','Sport',3000,'Automatic','Petrol',10,2024,1],
            ['audi-rs7','Audi','RS7','Sport',2200,'Automatic','Petrol',7,2024,1],
        ] as [$slug,$brand,$model,$cat,$price,$trans,$fuel,$pop,$year,$avail]) {
            Car::updateOrCreate(['slug'=>$slug], compact('brand','model','cat','price','trans','fuel','pop','year','avail') + ['seats'=>$slug==='porsche-911'?4:5]);
        }
    }
}
