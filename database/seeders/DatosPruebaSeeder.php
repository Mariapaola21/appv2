<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Persona;
use App\Models\Evento;
use App\Models\Artista;
use App\Models\Localidad;
use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\Estado;
use App\Models\TipoPersona;
use App\Models\MetodoPago;

class DatosPruebaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear artistas
        $artistas = [
            ['nombre' => 'Maluma', 'genero_musical' => 'Reggaeton', 'ciudad' => 'Medellín'],
            ['nombre' => 'J Balvin', 'genero_musical' => 'Reggaeton', 'ciudad' => 'Medellín'],
            ['nombre' => 'Karol G', 'genero_musical' => 'Reggaeton', 'ciudad' => 'Medellín'],
            ['nombre' => 'Shakira', 'genero_musical' => 'Pop Latino', 'ciudad' => 'Barranquilla'],
            ['nombre' => 'Carlos Vives', 'genero_musical' => 'Vallenato', 'ciudad' => 'Santa Marta'],
            ['nombre' => 'Juanes', 'genero_musical' => 'Rock Latino', 'ciudad' => 'Medellín'],
        ];

        foreach ($artistas as $artista) {
            Artista::create($artista);
        }

        // Crear localidades
        $localidades = [
            ['tipo_localidad' => 'VIP', 'cantidad_boletas' => 50, 'valor_boletas' => 500000],
            ['tipo_localidad' => 'Preferencial', 'cantidad_boletas' => 100, 'valor_boletas' => 300000],
            ['tipo_localidad' => 'General', 'cantidad_boletas' => 200, 'valor_boletas' => 150000],
            ['tipo_localidad' => 'Tribuna', 'cantidad_boletas' => 300, 'valor_boletas' => 80000],
        ];

        foreach ($localidades as $localidad) {
            Localidad::create($localidad);
        }

        // Crear personas (usuarios)
        $tipoComprador = TipoPersona::where('descripcion', 'Comprador')->first();
        $tipoAdmin = TipoPersona::where('descripcion', 'Administrador')->first();

        $personas = [
            [
                'nombre' => 'Juan Pérez',
                'correo' => 'juan@example.com',
                'documento' => '12345678',
                'contraseña' => bcrypt('password'),
                'id_tipo_persona' => $tipoComprador->id_tipo_persona
            ],
            [
                'nombre' => 'María García',
                'correo' => 'maria@example.com',
                'documento' => '87654321',
                'contraseña' => bcrypt('password'),
                'id_tipo_persona' => $tipoComprador->id_tipo_persona
            ],
            [
                'nombre' => 'Admin Sistema',
                'correo' => 'admin@example.com',
                'documento' => '11111111',
                'contraseña' => bcrypt('password'),
                'id_tipo_persona' => $tipoAdmin->id_tipo_persona
            ],
        ];

        foreach ($personas as $persona) {
            Persona::create($persona);
        }

        // Crear eventos
        $estadoDisponible = Estado::where('descripcion', 'Disponible')->first();
        $estadoAgotado = Estado::where('descripcion', 'Agotado')->first();

        $eventos = [
            [
                'nombre' => 'Concierto Maluma 2025',
                'descripcion' => 'El mejor concierto de reggaeton en Bogotá',
                'fecha' => now()->addDays(30)->format('Y-m-d'),
                'horario' => '20:00:00',
                'lugar' => 'Estadio El Campín',
                'municipio' => 'Bogotá',
                'departamento' => 'Cundinamarca',
                'id_estado' => $estadoDisponible->id_estado
            ],
            [
                'nombre' => 'Festival de Música Colombiana',
                'descripcion' => 'Celebra la música tradicional colombiana',
                'fecha' => now()->addDays(45)->format('Y-m-d'),
                'horario' => '19:00:00',
                'lugar' => 'Plaza de Bolívar',
                'municipio' => 'Bogotá',
                'departamento' => 'Cundinamarca',
                'id_estado' => $estadoDisponible->id_estado
            ],
            [
                'nombre' => 'Shakira en Medellín',
                'descripcion' => 'La reina del pop latino en su ciudad natal',
                'fecha' => now()->addDays(60)->format('Y-m-d'),
                'horario' => '21:00:00',
                'lugar' => 'Estadio Atanasio Girardot',
                'municipio' => 'Medellín',
                'departamento' => 'Antioquia',
                'id_estado' => $estadoAgotado->id_estado
            ],
        ];

        foreach ($eventos as $evento) {
            Evento::create($evento);
        }

        // Asociar artistas a eventos
        $evento1 = Evento::where('nombre', 'Concierto Maluma 2025')->first();
        $evento2 = Evento::where('nombre', 'Festival de Música Colombiana')->first();
        $evento3 = Evento::where('nombre', 'Shakira en Medellín')->first();

        $maluma = Artista::where('nombre', 'Maluma')->first();
        $carlosVives = Artista::where('nombre', 'Carlos Vives')->first();
        $shakira = Artista::where('nombre', 'Shakira')->first();

        $evento1->artistas()->attach($maluma->id_artistas);
        $evento2->artistas()->attach([$carlosVives->id_artistas, $maluma->id_artistas]);
        $evento3->artistas()->attach($shakira->id_artistas);

        // Asociar localidades a eventos
        $localidades = Localidad::all();
        foreach ([$evento1, $evento2, $evento3] as $evento) {
            foreach ($localidades as $localidad) {
                $evento->localidades()->attach($localidad->id_localidades_disponibles, [
                    'cantidad_disponible' => $localidad->cantidad_boletas
                ]);
            }
        }

        // Crear algunas compras de ejemplo
        $persona1 = Persona::where('correo', 'juan@example.com')->first();
        $persona2 = Persona::where('correo', 'maria@example.com')->first();
        $metodoPago = MetodoPago::first();

        $compras = [
            [
                'id_persona' => $persona1->id_persona,
                'id_evento' => $evento1->id_eventos_programados,
                'fecha_compra' => now()->subDays(5),
                'total' => 300000,
                'id_estado' => $estadoDisponible->id_estado,
                'id_metodo_pago' => $metodoPago->id
            ],
            [
                'id_persona' => $persona2->id_persona,
                'id_evento' => $evento2->id_eventos_programados,
                'fecha_compra' => now()->subDays(3),
                'total' => 150000,
                'id_estado' => $estadoDisponible->id_estado,
                'id_metodo_pago' => $metodoPago->id
            ],
        ];

        foreach ($compras as $compra) {
            Compra::create($compra);
        }

        // Crear detalles de compra
        $compra1 = Compra::first();
        $compra2 = Compra::skip(1)->first();
        $localidadGeneral = Localidad::where('tipo_localidad', 'General')->first();
        $localidadPreferencial = Localidad::where('tipo_localidad', 'Preferencial')->first();

        $detallesCompra = [
            [
                'id_compra' => $compra1->id,
                'id_persona' => $persona1->id_persona,
                'id_evento' => $evento1->id_eventos_programados,
                'id_localidad' => $localidadPreferencial->id_localidades_disponibles,
                'cantidad_boletas' => 1,
                'valor' => 300000
            ],
            [
                'id_compra' => $compra2->id,
                'id_persona' => $persona2->id_persona,
                'id_evento' => $evento2->id_eventos_programados,
                'id_localidad' => $localidadGeneral->id_localidades_disponibles,
                'cantidad_boletas' => 1,
                'valor' => 150000
            ],
        ];

        foreach ($detallesCompra as $detalle) {
            CompraDetalle::create($detalle);
        }
    }
}