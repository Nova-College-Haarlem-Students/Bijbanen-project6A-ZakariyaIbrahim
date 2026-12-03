<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Companies;
use App\Models\Branches;
use App\Models\Vacancies;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ah = Companies::create([
            'name' => 'Albert Heijn',
            'website' => 'https://www.ah.nl'
        ]);
        $jumbo = Companies::create([
            'name' => 'Jumbo',
            'website' => 'https://www.jumbo.com'
        ]);
        $deka = Companies::create([
            'name' => 'DekaMarkt',
            'website' => 'https://www.dekamarkt.nl'
        ]);
        $lidl = Companies::create([
            'name' => 'Lidl',
            'website' => 'https://www.lidl.nl'
        ]);

        $branch1 = Branches::create([
            'company_id' => $ah->id,
            'name' => 'Albert Heijn Noord',
            'address' => 'Santpoorterstraat 41',
            'description' => 'In een rustige wijk in Haarlem-Noord'
        ]);

        $branch2 = Branches::create([
            'company_id' => $jumbo->id,
            'name' => 'Jumbo Centrum',
            'address' => 'Gedempte Oude Gracht 66',
            'description' => 'In Haarlem centrum'
        ]);

        $branch3 = Branches::create([
            'company_id' => $deka->id,
            'name' => 'DekaMarkt Amsterdamsebuurt',
            'address' => 'Amsterdamstraat 30',
            'description' => 'Gezellig plein in de Amsterdamsebuurt.'
        ]);

        $branch4 = Branches::create([
            'company_id' => $lidl->id,
            'name' => 'Lidl Haarlem Schalkwijk',
            'address' => 'Professor Donderslaan 1',
            'description' => 'De enige Lidl in de stad van Haarlem.'
        ]);

        $branch5 = Branches::create([
            'company_id' => $ah->id,
            'name' => 'Albert Heijn Schipholweg',
            'address' => 'Clothildestraat 551',
            'description' => 'Grote Supermarkt in Haarlem-Oost.'
        ]);

        $vacancies = [
            ['title' => 'Vakkenvuller', 'description' => 'Zorg dat de schappen netjes zijn.', 'hours_per_week' => 8, 'min_age' => 15, 'hourly_pay' => 750, 'branch_id' => $branch1->id],
            ['title' => 'Kassamedewerker', 'description' => 'Ontvang klanten vriendelijk.', 'hours_per_week' => 12, 'min_age' => 16, 'hourly_pay' => 850, 'branch_id' => $branch1->id],
            ['title' => 'Vakkenvuller', 'description' => 'Zorg dat de schappen netjes zijn.', 'hours_per_week' => 6, 'min_age' => 14, 'hourly_pay' => 678, 'branch_id' => $branch2->id],
            ['title' => 'Magazijnmedewerker', 'description' => 'Orderpicking en opslag.', 'hours_per_week' => 20, 'min_age' => 18, 'hourly_pay' => 1100, 'branch_id' => $branch2->id],
            ['title' => 'Magazijnmedewerker', 'description' => 'Orderpicking en opslag.', 'hours_per_week' => 12, 'min_age' => 18, 'hourly_pay' => 1150, 'branch_id' => $branch3->id],
            ['title' => 'Klantenservice Medewerker', 'description' => 'Beantwoord vragen van de klanten.', 'hours_per_week' => 8, 'min_age' => 17, 'hourly_pay' => 950, 'branch_id' => $branch3->id],
            ['title' => 'Bakkerij Medewerker', 'description' => 'Bak vers brood en croissants.', 'hours_per_week' => 10, 'min_age' => 16, 'hourly_pay' => 875, 'branch_id' => $branch4->id],
            ['title' => 'IT specialist', 'description' => 'Houd de website werkend en netjes.', 'hours_per_week' => 30, 'min_age' => 21, 'hourly_pay' => 3025, 'branch_id' => $branch4->id],
            ['title' => 'Teamleider', 'description' => 'Ondersteun de filiaalmanager.', 'hours_per_week' => 24, 'min_age' => 18, 'hourly_pay' => 1350, 'branch_id' => $branch5->id],
            ['title' => 'IT specialist', 'description' => 'Houd de website werkend en netjes.', 'hours_per_week' => 35, 'min_age' => 21, 'hourly_pay' => 3770, 'branch_id' => $branch5->id],
        ];

        foreach ($vacancies as $vacancy) {
            Vacancies::create($vacancy);
        }
    }
}