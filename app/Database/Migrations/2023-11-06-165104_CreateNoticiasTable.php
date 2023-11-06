<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNoticiasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_noticia' => [
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'titulo' => [
                'type' => 'VARCHAR',
                'constraint' => '150',
            ],
            'descripcion' => [
                'type' => 'TEXT',
            ],
            'autor' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'fecha_publicacion' => [
                'type' => 'DATE',
            ],
            'enlace_imagen' => [
                'type' => 'VARCHAR',
                'constraint' => '200',
            ],
            'enlace_noticia' => [
                'type' => 'VARCHAR',
                'constraint' => '200',
            ],
            'id_categoria' => [
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => true,
            ],
            'etiquetas' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ], 

        ]);
        $this->forge->addKey('id_noticia', true);
        $this->forge->addForeignKey('id_categoria','categorias','id_categoria','CASCADE','CASCADE');
        $this->forge->createTable('noticias');

    }

    public function down()
    {
        $this->forge->dropTable('noticias');
        
    }
}
