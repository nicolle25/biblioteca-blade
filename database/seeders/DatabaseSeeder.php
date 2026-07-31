<?php

namespace Database\Seeders;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $autor1 = Autor::create([
            'nombre' => 'Isabel Allende',
            'nacionalidad' => 'Chilena',
            'fecha_nacimiento' => '1942-08-02',
        ]);

        $autor2 = Autor::create([
            'nombre' => 'Gabriel García Márquez',
            'nacionalidad' => 'Colombiana',
            'fecha_nacimiento' => '1927-03-06',
        ]);

        Libro::create(['autor_id' => $autor1->id, 'titulo' => 'La casa de los espíritus', 'anio_publicacion' => 1982, 'isbn' => '9780553383805']);
        Libro::create(['autor_id' => $autor2->id, 'titulo' => 'Cien años de soledad', 'anio_publicacion' => 1967, 'isbn' => '9780307474728']);
    }
}
