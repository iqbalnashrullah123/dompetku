<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'iqbal@dompetku.test'],
            [
                'name' => 'Iqbal Nashrullah',
                'password' => Hash::make('password123'),
            ]
        );

        $categories = [
            ['name' => 'Uang Saku / Gaji', 'type' => 'income', 'color' => '#10B981'],
            ['name' => 'Makan & Minum', 'type' => 'expense', 'color' => '#EF4444'],
            ['name' => 'Transportasi', 'type' => 'expense', 'color' => '#F59E0B'],
            ['name' => 'Kebutuhan Kuliah', 'type' => 'expense', 'color' => '#3B82F6'],
            ['name' => 'Hiburan & Kopi', 'type' => 'expense', 'color' => '#8B5CF6'],
        ];

        $savedCats = [];
        foreach ($categories as $cat) {
            $savedCats[$cat['name']] = Category::firstOrCreate(
                ['user_id' => $user->id, 'name' => $cat['name']],
                ['type' => $cat['type'], 'color' => $cat['color']]
            );
        }

        if ($user->transactions()->count() === 0) {
            Transaction::create([
                'user_id' => $user->id,
                'category_id' => $savedCats['Uang Saku / Gaji']->id,
                'amount' => 2500000,
                'transaction_date' => now()->startOfMonth()->addDays(1),
                'description' => 'Uang bulanan awal bulan',
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'category_id' => $savedCats['Makan & Minum']->id,
                'amount' => 450000,
                'transaction_date' => now()->subDays(2),
                'description' => 'Belanja makan mingguan',
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'category_id' => $savedCats['Transportasi']->id,
                'amount' => 150000,
                'transaction_date' => now()->subDays(1),
                'description' => 'Isi bensin motor',
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'category_id' => $savedCats['Hiburan & Kopi']->id,
                'amount' => 180000,
                'transaction_date' => now(),
                'description' => 'Nongkrong & ngopi',
            ]);
        }

        Budget::firstOrCreate(
            [
                'user_id' => $user->id,
                'category_id' => $savedCats['Makan & Minum']->id,
                'month' => now()->month,
                'year' => now()->year,
            ],
            ['amount_limit' => 800000]
        );

        Budget::firstOrCreate(
            [
                'user_id' => $user->id,
                'category_id' => $savedCats['Hiburan & Kopi']->id,
                'month' => now()->month,
                'year' => now()->year,
            ],
            ['amount_limit' => 200000]
        );
    }
}