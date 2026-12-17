<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $customers = [
            ['Ali Ahmed', 'ali.ahmed@example.test', '03001234501'],
            ['Usman Khan', 'usman.khan@example.test', '03001234502'],
            ['Hassan Raza', 'hassan.raza@example.test', '03001234503'],
            ['Ayesha Malik', 'ayesha.malik@example.test', '03001234504'],
            ['Fatima Noor', 'fatima.noor@example.test', '03001234505'],
            ['Bilal Hussain', 'bilal.hussain@example.test', '03001234506'],
            ['Sara Ahmed', 'sara.ahmed@example.test', '03001234507'],
            ['Hamza Ali', 'hamza.ali@example.test', '03001234508'],
            ['Zainab Khan', 'zainab.khan@example.test', '03001234509'],
            ['Ahmed Raza', 'ahmed.raza@example.test', '03001234510'],
            ['Maryam Iqbal', 'maryam.iqbal@example.test', '03001234511'],
            ['Abdullah Malik', 'abdullah.malik@example.test', '03001234512'],
            ['Hira Shah', 'hira.shah@example.test', '03001234513'],
            ['Danish Akram', 'danish.akram@example.test', '03001234514'],
            ['Noor Fatima', 'noor.fatima@example.test', '03001234515'],
            ['Saad Ahmed', 'saad.ahmed@example.test', '03001234516'],
            ['Maham Asif', 'maham.asif@example.test', '03001234517'],
            ['Omar Farooq', 'omar.farooq@example.test', '03001234518'],
            ['Iqra Javed', 'iqra.javed@example.test', '03001234519'],
            ['Talha Sheikh', 'talha.sheikh@example.test', '03001234520'],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                [
                    'name' => $customer[0],
                    'email' => $customer[1],
                    'phone' => $customer[2],
                    'address' =>  'Rawalpindi, Pakistan',
                ]
            );
        }
    }
}
