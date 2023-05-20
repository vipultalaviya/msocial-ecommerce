<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AppVersion;

class AppVersionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contents = ['android', 'ios'];

    	foreach ($contents as $key => $content) {
	        AppVersion::create([
	        	'type' => $content,
	        	'version' => 1,
	        	'user_type' => 1,
	        ]);
    	}
    }
}
