<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => '3CE',            'slug' => '3ce',            'logo_url' => 'logo-img/3ce/3ce.jpg'],
            ['name' => 'CeraVe',         'slug' => 'cerave',         'logo_url' => 'logo-img/cerave/cerave.png'],
            ['name' => 'Cetaphil',       'slug' => 'cetaphil',       'logo_url' => 'logo-img/cetaphil/cetaphil.png'],
            ['name' => 'Chanel',         'slug' => 'chanel',         'logo_url' => 'logo-img/chanel/chanel.png'],
            ['name' => 'Cocoon',         'slug' => 'cocoon',         'logo_url' => 'logo-img/cocoon/cocoon.png'],
            ['name' => 'Dove',           'slug' => 'dove',           'logo_url' => 'logo-img/dove/dove.jpg'],
            ['name' => 'Innisfree',      'slug' => 'innisfree',      'logo_url' => 'logo-img/innisfree/innisfree.jpg'],
            ['name' => "L'Oréal Paris",  'slug' => 'l-oreal-paris',  'logo_url' => 'logo-img/l-oreal-paris/l-oreal-paris.png'],
            ['name' => 'La Roche-Posay', 'slug' => 'la-roche-posay', 'logo_url' => 'logo-img/la-roche-posay/la-roche-posay.png'],
            ['name' => 'Laneige',        'slug' => 'laneige',        'logo_url' => 'logo-img/laneige/laneige.webp'],
            ['name' => 'MAC',            'slug' => 'mac',            'logo_url' => 'logo-img/mac/mac.jpg'],
            ['name' => 'Maybelline',     'slug' => 'maybelline',     'logo_url' => 'logo-img/maybelline/maybelline.png'],
            ['name' => 'Nivea',          'slug' => 'nivea',          'logo_url' => 'logo-img/nivea/nivea.webp'],
            ['name' => 'Pantene',        'slug' => 'pantene',        'logo_url' => 'logo-img/pantene/pantene.jpg'],
            ['name' => 'Romand',         'slug' => 'romand',         'logo_url' => 'logo-img/romand/romand.webp'],
            ['name' => 'The Ordinary',   'slug' => 'the-ordinary',   'logo_url' => 'logo-img/the-ordinary/the-ordinary.png'],
            ['name' => 'TRESemmé',       'slug' => 'tresemme',       'logo_url' => 'logo-img/tresemme/tresemme.png'],
            ['name' => 'Vaseline',       'slug' => 'vaseline',       'logo_url' => 'logo-img/vaseline/vaseline.jpg'],
        ];

        $now = now();

        foreach ($brands as $brand) {
            DB::table('brands')->insertOrIgnore([
                'name'       => $brand['name'],
                'slug'       => $brand['slug'],
                'logo_url'   => $brand['logo_url'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
