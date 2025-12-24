<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RFID;

class RFIDSeeder extends Seeder
{
    public function run(): void
    {
        RFID::create(["rfid_tag" => "BB E9 8C BB"]);
        RFID::create(["rfid_tag" => "76 88 C2 F7"]);
        RFID::create(["rfid_tag" => "12 34 56 78"]);
    }
}