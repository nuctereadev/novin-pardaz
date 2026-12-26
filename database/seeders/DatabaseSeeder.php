<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SiteContentSeeder::class);

        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@novinpardaz.ir')],
            [
                'name' => 'مدیر نوین‌پرداز',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'novin1405')),
            ],
        );
    }
}
