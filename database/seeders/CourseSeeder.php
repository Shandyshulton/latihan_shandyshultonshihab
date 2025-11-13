<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Course;
use App\Models\Category;
use App\Models\Writer;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $categories = Category::all();
        $writers = Writer::all();

        foreach ($categories as $cat) {
            for ($i=0;$i<5;$i++){
                Course::create([
                    'category_id'=>$cat->id,
                    'writer_id'=>$writers->random()->id,
                    'title'=>$faker->sentence(5),
                    'excerpt'=>$faker->paragraph(1),
                    'content'=>collect($faker->paragraphs(4))->map(fn($p)=>"<p>$p</p>")->implode(''),
                    'image'=>'https://picsum.photos/800/400?random='.$faker->numberBetween(1,1000),
                ]);
            }
        }
    }
}
