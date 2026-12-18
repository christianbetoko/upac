<?php

namespace Database\Seeders;

use App\Models\CompteBancaire;
use Illuminate\Database\Seeder;

/**
 * Comptes bancaires officiels de l'UPAC (relevés Rawbank 2026 et Equity BCDC).
 * Relançable sans doublon : chaque compte est retrouvé par son numéro. Met aussi à jour la FAQ sur les comptes.
 * php artisan db:seed --class=CompteBancaireSeeder --force
 */
class CompteBancaireSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Rawbank',
                'number' => '05100 00010 01080412901 08',
                'holder' => 'Université Panafricaine du Congo',
                'currency' => 'USD',
                'swift' => 'RAWBCDKI',
                'iban' => 'CD48 0510 0000 1001 0804 1290 108',
                'purpose' => 'Frais d\'inscription et frais académiques',
                'translations' => ['en' => ['purpose' => 'Application and tuition fees']],
                'status' => true,
                'sort' => 1,
            ],
            [
                'name' => 'Equity BCDC',
                'number' => '00018000130108826120057',
                'holder' => 'Université Panafricaine du Congo',
                'currency' => 'USD',
                'swift' => null,
                'iban' => null,
                'purpose' => 'Frais d\'inscription et frais académiques',
                'translations' => ['en' => ['purpose' => 'Application and tuition fees']],
                'status' => true,
                'sort' => 2,
            ],
        ];

        foreach ($accounts as $account) {
            CompteBancaire::updateOrCreate(['number' => $account['number']], $account);
        }

        // Questions de la FAQ sur les comptes bancaires, à jour avec les comptes ci-dessus
        $this->call(FaqComptesBancairesSeeder::class);
    }
}
