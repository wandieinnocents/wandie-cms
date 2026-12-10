<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Size;
use App\Models\Color;

class SizeColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Common Sizes
        $sizes = [
            ['size_name' => 'XS', 'size_code' => 'XS'],
            ['size_name' => 'S', 'size_code' => 'S'],
            ['size_name' => 'M', 'size_code' => 'M'],
            ['size_name' => 'L', 'size_code' => 'L'],
            ['size_name' => 'XL', 'size_code' => 'XL'],
            ['size_name' => 'XXL', 'size_code' => 'XXL'],
            ['size_name' => 'XXXL', 'size_code' => 'XXXL'],
            ['size_name' => '28', 'size_code' => '28'],
            ['size_name' => '30', 'size_code' => '30'],
            ['size_name' => '32', 'size_code' => '32'],
            ['size_name' => '34', 'size_code' => '34'],
            ['size_name' => '36', 'size_code' => '36'],
            ['size_name' => '38', 'size_code' => '38'],
            ['size_name' => '40', 'size_code' => '40'],
            ['size_name' => '42', 'size_code' => '42'],
            ['size_name' => '44', 'size_code' => '44'],
            ['size_name' => '46', 'size_code' => '46'],
            ['size_name' => '48', 'size_code' => '48'],
            ['size_name' => '50', 'size_code' => '50'],
            ['size_name' => 'Small', 'size_code' => 'SM'],
            ['size_name' => 'Medium', 'size_code' => 'MD'],
            ['size_name' => 'Large', 'size_code' => 'LG'],
            ['size_name' => 'One Size', 'size_code' => 'OS'],
        ];

        foreach ($sizes as $size) {
            Size::firstOrCreate(
                ['size_name' => $size['size_name']],
                $size
            );
        }

        // Common Colors
        $colors = [
            ['color_name' => 'White'],
            ['color_name' => 'Black'],
            ['color_name' => 'Orange'],
            ['color_name' => 'Forest Green'],
            ['color_name' => 'Army Green'],
            ['color_name' => 'Green'],
            ['color_name' => 'Lemon Green'],
            ['color_name' => 'Cream'],
            ['color_name' => 'Navy Blue'],
            ['color_name' => 'Royal Blue'],
            ['color_name' => 'Ocean Blue'],
            ['color_name' => 'Grey'],
            ['color_name' => 'Baby Pink'],
            ['color_name' => 'Hot Pink'],
            ['color_name' => 'Red'],
            ['color_name' => 'Yellow'],
            ['color_name' => 'Beige'],
            ['color_name' => 'Maroon'],
            ['color_name' => 'Purple'],
            ['color_name' => 'White Black'],
            ['color_name' => 'White Royal Blue'],
            ['color_name' => 'White Green'],
            ['color_name' => 'White Ocean Blue'],
            ['color_name' => 'White Orange'],
            ['color_name' => 'White Navy Blue'],
            ['color_name' => 'White Red'],
            ['color_name' => 'Black Plain'],
            ['color_name' => 'Black White'],
            ['color_name' => 'Orange Plain'],
            ['color_name' => 'Orange Black'],
            ['color_name' => 'Orange White'],
            ['color_name' => 'Forest Green Plain'],
            ['color_name' => 'Army Green White'],
            ['color_name' => 'Forest Green White'],
            ['color_name' => 'Green Black'],
            ['color_name' => 'Lemon Green Plain'],
            ['color_name' => 'Lemon Green Black'],
            ['color_name' => 'Green Yellow'],
            ['color_name' => 'Cream Plain'],
            ['color_name' => 'Cream Black'],
            ['color_name' => 'Cream Green'],
            ['color_name' => 'Navy Blue Plain'],
            ['color_name' => 'Navy Blue White'],
            ['color_name' => 'Royal Blue Plain'],
            ['color_name' => 'Royal Blue White'],
            ['color_name' => 'Royal Blue Black'],
            ['color_name' => 'Ocean Blue Plain'],
            ['color_name' => 'Ocean Blue White'],
            ['color_name' => 'Ocean Blue Black'],
            ['color_name' => 'Grey Plain'],
            ['color_name' => 'Grey Black'],
            ['color_name' => 'Baby Pink Plain'],
            ['color_name' => 'Baby Pink Black'],
            ['color_name' => 'Hot Pink Plain'],
            ['color_name' => 'Hot Pink Black'],
            ['color_name' => 'Red Plain'],
            ['color_name' => 'Red Black'],
            ['color_name' => 'Red White'],
            ['color_name' => 'Yellow Plain'],
            ['color_name' => 'Yellow Black'],
            ['color_name' => 'Beige Plain'],
            ['color_name' => 'Beige Black'],
            ['color_name' => 'Maroon Plain'],
            ['color_name' => 'Maroon Black'],
            ['color_name' => 'Maroon White'],
            ['color_name' => 'Purple Plain'],
            ['color_name' => 'Purple White'],
            ['color_name' => 'Purple Black'],
            ['color_name' => 'Cream Cream'],
            ['color_name' => 'White Ocean'],
            ['color_name' => 'White Plain'],
            ['color_name' => 'White Royal'],
            ['color_name' => 'White Navy'],
            ['color_name' => 'Lemon Black'],
            ['color_name' => 'Green White'],
            ['color_name' => 'Ocean Black'],
            ['color_name' => 'Navy Plain'],
            ['color_name' => 'Ocean Plain'],
            ['color_name' => 'White Yellow'],
            ['color_name' => 'Royal Plain'],
            ['color_name' => 'White Maroon'],
            ['color_name' => 'Baby Pink White'],
            ['color_name' => 'Green Plain'],
        ];

        foreach ($colors as $color) {
            Color::firstOrCreate(
                ['color_name' => $color['color_name']],
                $color
            );
        }

        $this->command?->info('Sizes and Colors seeded successfully!');
    }
}
