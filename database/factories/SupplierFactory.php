<?php

namespace Database\Factories;

use App\Models\Jantina;
use Illuminate\Database\Eloquent\Factories\Factory;
use RuntimeException;

/**
 * @extends Factory<\App\Models\Supplier>
 */
class SupplierFactory extends Factory
{
    /*
    |--------------------------------------------------------------------------
    | Malay Names
    |--------------------------------------------------------------------------
    */

    private array $maleMalayFirstNames = [
        'Ahmad',
        'Muhammad',
        'Mohd',
        'Amirul',
        'Hakim',
        'Haziq',
        'Firdaus',
        'Syafiq',
        'Faris',
        'Azlan',
        'Faizal',
        'Irfan',
        'Danish',
        'Imran',
        'Aiman',
        'Hafiz',
        'Khairul',
        'Zulkifli',
        'Shahril',
        'Nazri',
    ];

    private array $femaleMalayFirstNames = [
        'Nur',
        'Nurul',
        'Siti',
        'Aisyah',
        'Aminah',
        'Farah',
        'Nadia',
        'Huda',
        'Nabila',
        'Sofea',
        'Hannah',
        'Zulaikha',
        'Balqis',
        'Syafiqah',
        'Atiqah',
        'Amirah',
        'Nadiah',
        'Fatin',
        'Zarina',
        'Salmah',
    ];

    private array $malayParentNames = [
        'Abdullah',
        'Abdul Rahman',
        'Hassan',
        'Ismail',
        'Ibrahim',
        'Yusof',
        'Hamid',
        'Omar',
        'Mahmud',
        'Zakaria',
        'Osman',
        'Jamaludin',
        'Zainal',
        'Kamarudin',
        'Salleh',
    ];

    /*
    |--------------------------------------------------------------------------
    | Chinese Malaysian Names
    |--------------------------------------------------------------------------
    */

    private array $maleChineseGivenNames = [
        'Wei Jian',
        'Jun Hao',
        'Kai Wen',
        'Ming Jie',
        'Chee Keong',
        'Kok Leong',
        'Jia Hao',
        'Zhi Wei',
        'Wei Ming',
        'Chun Kit',
        'Kian Seng',
        'Yong Jie',
        'Jin Wei',
        'Han Ming',
        'Kah Wai',
    ];

    private array $femaleChineseGivenNames = [
        'Mei Ling',
        'Xin Yi',
        'Hui Min',
        'Jia Ying',
        'Li Wen',
        'Pei Shan',
        'Siew Mei',
        'Yi Ting',
        'Wei Ling',
        'Su Yin',
        'Chia Hui',
        'Xiu Ying',
        'Jia Min',
        'Wen Qi',
        'Mei Xin',
    ];

    private array $chineseSurnames = [
        'Tan',
        'Lim',
        'Lee',
        'Wong',
        'Ng',
        'Ong',
        'Chong',
        'Chan',
        'Teh',
        'Khoo',
        'Liew',
        'Low',
        'Goh',
        'Yap',
        'Chew',
    ];

    /*
    |--------------------------------------------------------------------------
    | Indian Malaysian Names
    |--------------------------------------------------------------------------
    */

    private array $maleIndianGivenNames = [
        'Arun',
        'Kumar',
        'Raj',
        'Vijay',
        'Suresh',
        'Dinesh',
        'Karthik',
        'Prakash',
        'Ramesh',
        'Ganesh',
        'Mohan',
        'Viknesh',
        'Saravanan',
        'Ravi',
        'Ashwin',
    ];

    private array $femaleIndianGivenNames = [
        'Priya',
        'Kavitha',
        'Anjali',
        'Divya',
        'Shalini',
        'Meena',
        'Lakshmi',
        'Nisha',
        'Deepa',
        'Sangeetha',
        'Pavitra',
        'Revathi',
        'Anusha',
        'Devi',
        'Vimala',
    ];

    private array $indianParentNames = [
        'Kumar',
        'Rajan',
        'Mohan',
        'Subramaniam',
        'Krishnan',
        'Selvaraj',
        'Murugan',
        'Ravi',
        'Ganesan',
        'Ramasamy',
        'Muthu',
        'Perumal',
        'Sivakumar',
        'Maniam',
        'Nadarajan',
    ];

    /*
    |--------------------------------------------------------------------------
    | Malaysian States and Federal Territories
    |--------------------------------------------------------------------------
    */

    private array $states = [
        'Johor',
        'Kedah',
        'Kelantan',
        'Melaka',
        'Negeri Sembilan',
        'Pahang',
        'Perak',
        'Perlis',
        'Pulau Pinang',
        'Sabah',
        'Sarawak',
        'Selangor',
        'Terengganu',
        'Kuala Lumpur',
        'Labuan',
        'Putrajaya',
    ];

    /*
    |--------------------------------------------------------------------------
    | Malaysian-Style Company Names
    |--------------------------------------------------------------------------
    */

    private array $companyPrefixes = [
        'Maju',
        'Gemilang',
        'Cemerlang',
        'Dinamik',
        'Bersatu',
        'Wawasan',
        'Sentosa',
        'Mega',
        'Prima',
        'Global',
        'Makmur',
        'Bestari',
        'Teguh',
        'Seri',
        'Puncak',
    ];

    private array $companyActivities = [
        'Trading',
        'Resources',
        'Enterprise',
        'Services',
        'Supplies',
        'Technology',
        'Engineering',
        'Logistics',
        'Marketing',
        'Solutions',
        'Industries',
        'Distribution',
        'Manufacturing',
        'Consultancy',
        'Ventures',
    ];

    /*
    |--------------------------------------------------------------------------
    | Default Factory Definition
    |--------------------------------------------------------------------------
    |
    | The normal Supplier factory should be used together with either the
    | lelaki() or perempuan() state. The state replaces the temporary name
    | and jantina_id values with a consistent Malaysian name and lookup ID.
    |
    */

    public function definition(): array
    {
        return [
            'name' => $this->generateMaleName(),

            // Replaced by lelaki() or perempuan().
            'jantina_id' => null,

            'company_name' => $this->generateCompanyName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => $this->generateMalaysianPhone(),
            'state' => fake()->randomElement($this->states),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Lelaki Factory State
    |--------------------------------------------------------------------------
    */

    public function lelaki(): static
    {
        return $this->state(function (): array {
            $jantinaId = Jantina::query()
                ->where('name', 'Lelaki')
                ->value('id');

            if ($jantinaId === null) {
                throw new RuntimeException(
                    'Rekod Jantina "Lelaki" tidak ditemui. ' .
                    'Jalankan JantinaSeeder terlebih dahulu.'
                );
            }

            return [
                'name' => $this->generateMaleName(),
                'jantina_id' => $jantinaId,
            ];
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Perempuan Factory State
    |--------------------------------------------------------------------------
    */

    public function perempuan(): static
    {
        return $this->state(function (): array {
            $jantinaId = Jantina::query()
                ->where('name', 'Perempuan')
                ->value('id');

            if ($jantinaId === null) {
                throw new RuntimeException(
                    'Rekod Jantina "Perempuan" tidak ditemui. ' .
                    'Jalankan JantinaSeeder terlebih dahulu.'
                );
            }

            return [
                'name' => $this->generateFemaleName(),
                'jantina_id' => $jantinaId,
            ];
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Malaysian Name Generators
    |--------------------------------------------------------------------------
    */

    private function generateMaleName(): string
    {
        $community = fake()->randomElement([
            'Malay',
            'Chinese',
            'Indian',
        ]);

        return match ($community) {
            'Malay' => sprintf(
                '%s bin %s',
                fake()->randomElement($this->maleMalayFirstNames),
                fake()->randomElement($this->malayParentNames)
            ),

            'Chinese' => sprintf(
                '%s %s',
                fake()->randomElement($this->chineseSurnames),
                fake()->randomElement($this->maleChineseGivenNames)
            ),

            'Indian' => sprintf(
                '%s a/l %s',
                fake()->randomElement($this->maleIndianGivenNames),
                fake()->randomElement($this->indianParentNames)
            ),
        };
    }

    private function generateFemaleName(): string
    {
        $community = fake()->randomElement([
            'Malay',
            'Chinese',
            'Indian',
        ]);

        return match ($community) {
            'Malay' => sprintf(
                '%s binti %s',
                fake()->randomElement($this->femaleMalayFirstNames),
                fake()->randomElement($this->malayParentNames)
            ),

            'Chinese' => sprintf(
                '%s %s',
                fake()->randomElement($this->chineseSurnames),
                fake()->randomElement($this->femaleChineseGivenNames)
            ),

            'Indian' => sprintf(
                '%s a/p %s',
                fake()->randomElement($this->femaleIndianGivenNames),
                fake()->randomElement($this->indianParentNames)
            ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Company and Phone Generators
    |--------------------------------------------------------------------------
    */

    private function generateCompanyName(): string
    {
        return sprintf(
            '%s %s',
            fake()->randomElement($this->companyPrefixes),
            fake()->randomElement($this->companyActivities)
        );
    }

    private function generateMalaysianPhone(): string
    {
        $prefix = fake()->randomElement([
            '010',
            '011',
            '012',
            '013',
            '014',
            '016',
            '017',
            '018',
            '019',
        ]);

        return sprintf(
            '%s-%s',
            $prefix,
            fake()->numerify('#######')
        );
    }
}
