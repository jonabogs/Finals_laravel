<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Town;
use App\Models\Barangay;
use App\Models\Purok;
class LocationSeeder extends Seeder {
    public function run(): void {
        for($t=1;$t<=10;$t++){
            $town = Town::create(['name'=>"Town {$t}"]);
            for($b=1;$b<=5;$b++){
                $barangay = Barangay::create(['name'=>"Barangay {$t}-{$b}",'town_id'=>$town->id]);
                for($p=1;$p<=5;$p++){
                    Purok::create(['name'=>"Purok {$t}-{$b}-{$p}",'barangay_id'=>$barangay->id]);
                }
            }
        }
    }
}
