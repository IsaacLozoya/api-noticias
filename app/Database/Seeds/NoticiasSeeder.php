<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NoticiasSeeder extends Seeder
{
    public function run()
    {
        $noticias=[
            [
                'titulo' => 'Noticia 1',
                'descripcion' => 'Descripción de la noticia 1',
                'autor' => 'Autor 1',
                'enlace_imagen' => 'https://www.google.com/url?sa=i&url=https%3A%2',              
                'enlace_noticia' => 'TEST',
                'id_categoria' => '4',
                'etiquetas' => 'TEST',                
            ],
            [
                'titulo' => 'Noticia 2',
                'descripcion' => 'Descripción de la noticia 2',
                'autor' => 'Autor 2',
                'enlace_imagen' => 'https://www.google.com/url?sa=i&url=https%3A%2',
                'enlace_noticia' => 'TEST',
                'id_categoria' => '4',
                'etiquetas' => 'TEST',               

            ]

        ];
        $this->db->table('noticias')->insertBatch($noticias);
    }
}
