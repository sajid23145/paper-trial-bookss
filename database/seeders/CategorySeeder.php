<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $categories = [
            [
                'name' => 'Fiction',
                'description' => 'Imaginative stories and novels.'
            ],
            [
                'name' => 'Technology',
                'description' => 'Programming, computers and technology.'
            ],
            [
                'name' => 'Science',
                'description' => 'Scientific knowledge and discoveries.'
            ],
            [
                'name' => 'Business',
                'description' => 'Business, finance and entrepreneurship.'
            ],
            [
                'name' => 'History',
                'description' => 'Historical events and biographies.'
            ],
            [
                'name' => 'Education',
                'description' => 'Educational and academic books.'
            ],
            [
                'name' => 'Self Development',
                'description' => 'Personal growth and productivity.'
            ],
            [
                'name' => 'Mystery',
                'description' => 'Mystery and detective stories.'
            ],
            [
                'name' => 'Children',
                'description' => 'Books for young readers.'
            ],
            [
                'name' => 'Romance',
                'description' => 'Romantic stories and novels.'
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']
                ],
                $category
            );
        }
    }
}
