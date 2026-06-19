<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sitio;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name'     => 'Usuario Prueba',
            'email'    => 'prueba@test.com',
            'password' => Hash::make('password123'),
        ]);

        $sitios = [
            ['titulo' => 'Laravel Docs',        'url' => 'https://laravel.com/docs',      'categoria' => 'Educación',      'descripcion' => 'Documentación oficial de Laravel.',          'destacado' => true],
            ['titulo' => 'GitHub',               'url' => 'https://github.com',            'categoria' => 'Herramientas',   'descripcion' => 'Plataforma de control de versiones.',        'destacado' => true],
            ['titulo' => 'Hacker News',          'url' => 'https://news.ycombinator.com',  'categoria' => 'Noticias',       'descripcion' => 'Noticias de tecnología y startups.',         'destacado' => false],
            ['titulo' => 'YouTube',              'url' => 'https://youtube.com',           'categoria' => 'Entretenimiento','descripcion' => 'Videos y tutoriales en línea.',             'destacado' => false],
            ['titulo' => 'Tailwind CSS',         'url' => 'https://tailwindcss.com',       'categoria' => 'Educación',      'descripcion' => 'Framework CSS utility-first.',               'destacado' => true],
        ];

        foreach ($sitios as $sitio) {
            $user->sitios()->create($sitio);
        }
    }
}