<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            ['iso_code' => 'DZ', 'name' => 'Algérie', 'country_code' => '+213', 'status' => true],
            ['iso_code' => 'BJ', 'name' => 'Bénin', 'country_code' => '+229', 'status' => true],
            ['iso_code' => 'BF', 'name' => 'Burkina Faso', 'country_code' => '+226', 'status' => true],
            ['iso_code' => 'BI', 'name' => 'Burundi', 'country_code' => '+257', 'status' => true],
            ['iso_code' => 'CM', 'name' => 'Cameroun', 'country_code' => '+237', 'status' => true],
            ['iso_code' => 'CF', 'name' => 'République Centrafricaine', 'country_code' => '+236', 'status' => true],
            ['iso_code' => 'TD', 'name' => 'Tchad', 'country_code' => '+235', 'status' => true],
            ['iso_code' => 'KM', 'name' => 'Comores', 'country_code' => '+269', 'status' => true],
            ['iso_code' => 'CG', 'name' => 'Congo-Brazzaville', 'country_code' => '+242', 'status' => true],
            ['iso_code' => 'CD', 'name' => 'Congo-Kinshasa (RDC)', 'country_code' => '+243', 'status' => true],
            ['iso_code' => 'CI', 'name' => 'Côte d\'Ivoire', 'country_code' => '+225', 'status' => true],
            ['iso_code' => 'DJ', 'name' => 'Djibouti', 'country_code' => '+253', 'status' => true],
            ['iso_code' => 'EG', 'name' => 'Égypte', 'country_code' => '+20', 'status' => true], // Utilisation du français limitée
            ['iso_code' => 'GQ', 'name' => 'Guinée Équatoriale', 'country_code' => '+240', 'status' => true],
            ['iso_code' => 'GA', 'name' => 'Gabon', 'country_code' => '+241', 'status' => true],
            ['iso_code' => 'GN', 'name' => 'Guinée', 'country_code' => '+224', 'status' => true],
            ['iso_code' => 'MG', 'name' => 'Madagascar', 'country_code' => '+261', 'status' => true],
            ['iso_code' => 'ML', 'name' => 'Mali', 'country_code' => '+223', 'status' => true],
            ['iso_code' => 'MA', 'name' => 'Maroc', 'country_code' => '+212', 'status' => true],
            ['iso_code' => 'MR', 'name' => 'Mauritanie', 'country_code' => '+222', 'status' => true],
            ['iso_code' => 'MU', 'name' => 'Maurice', 'country_code' => '+230', 'status' => true],
            ['iso_code' => 'NE', 'name' => 'Niger', 'country_code' => '+227', 'status' => true],
            ['iso_code' => 'RW', 'name' => 'Rwanda', 'country_code' => '+250', 'status' => true],
            ['iso_code' => 'SN', 'name' => 'Sénégal', 'country_code' => '+221', 'status' => true],
            ['iso_code' => 'SC', 'name' => 'Seychelles', 'country_code' => '+248', 'status' => true],
            ['iso_code' => 'TG', 'name' => 'Togo', 'country_code' => '+228', 'status' => true],
            ['iso_code' => 'TN', 'name' => 'Tunisie', 'country_code' => '+216', 'status' => true],
        ];

        DB::table('countries')->insert($countries);
    }

}
