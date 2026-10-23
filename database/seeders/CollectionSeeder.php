<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Collection;
use Illuminate\Database\Seeder;

class CollectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $collections = [[

                'title'       => 'Mars at Dawn',
                'creator'     => 'Aria Voss',
                'price_eth'   => 0.85,
                'image'       => 'mars.jpg',
                'collection'  => 'Solar System',
                'description' => 'A quiet sunrise over the rust-red plains of Mars, with Phobos rising above the horizon.',
            ],
            [
                'title'       => 'Mercury\'s Brightest Side',
                'creator'     => 'Leo Marchetti',
                'price_eth'   => 1.45,
                'image'       => 'mercury.jpg',
                'collection'  => 'Solar System',
                'description' => 'Mercury\'s Brightest Side like a sand dune in the vast Sahara Desert, where the Days are very long and seem endless.',
            ],
            [
                'title'       => 'Jupiter\'s Great Storm',
                'creator'     => 'Mira Okafor',
                'price_eth'   => 1.10,
                'image'       => 'jupiter.jpg',
                'collection'  => 'Solar System',
                'description' => 'The Great Red Spot swirling in layers of amber and cream, painted in a digital oil style.',
            ],
            [
                'title'       => 'Neptune Blue Hour',
                'creator'     => 'Kai Tanaka',
                'price_eth'   => 0.62,
                'image'       => 'neptune.jpg',
                'collection'  => 'Solar System',
                'description' => 'Deep cobalt winds race across Neptune while Triton drifts silently in the distance.',
            ],
            [
                'title'       => 'Nebula Lullaby',
                'creator'     => 'Selene Park',
                'price_eth'   => 2.30,
                'image'       => 'nebula.jpg',
                'collection'  => 'Deep Space',
                'description' => 'Soft clouds of violet and teal gas where new stars are born, rendered in dreamy gradients.',
            ],
            [
                'title'       => 'Event Horizon',
                'creator'     => 'Dmitri Volkov',
                'price_eth'   => 3.75,
                'image'       => 'eventhorizon.jpg',
                'collection'  => 'Deep Space',
                'description' => 'Light bends around a black hole in a glowing ring, the point of no return.',
            ],
            [
                'title'       => 'Andromeda Drift',
                'creator'     => 'Aria Voss',
                'price_eth'   => 1.90,
                'image'       => 'andromeda.jpg',
                'collection'  => 'Deep Space',
                'description' => 'Our nearest galactic neighbor, seen as a slow spiral of two trillion stars.',
            ],
            [
                'title'       => 'Pulsar Heartbeat',
                'creator'     => 'Noor Hadid',
                'price_eth'   => 0.95,
                'image'       => 'pulsar.jpg',
                'collection'  => 'Deep Space',
                'description' => 'A rotating neutron star sends out rhythmic beams of light across the void.',
            ],
            [
                'title'       => 'Orion\'s Belt',
                'creator'     => 'Leo Marchetti',
                'price_eth'   => 0.70,
                'image'       => 'orion.jpg',
                'collection'  => 'Constellations',
                'description' => 'Three bright stars in a line, drawn with fine silver threads on a midnight canvas.',
            ],
            [
                'title'       => 'Ursa Major Map',
                'creator'     => 'Selene Park',
                'price_eth'   => 0.48,
                'image'       => 'ursa.jpg',
                'collection'  => 'Constellations',
                'description' => 'The Great Bear mapped in the style of a vintage planetarium chart.',
            ],
            [
                'title'       => 'Total Solar Eclipse',
                'creator'     => 'Kai Tanaka',
                'price_eth'   => 2.05,
                'image'       => 'eclipse.jpg',
                'collection'  => 'Cosmic Phenomena',
                'description' => 'The moon covers the sun, leaving a shimmering corona across the darkened sky.',
            ],
            [
                'title'       => 'Aurora Over the Dome',
                'creator'     => 'Mira Okafor',
                'price_eth'   => 1.25,
                'image'       => 'aurora.png',
                'collection'  => 'Cosmic Phenomena',
                'description' => 'Green and violet auroras ripple above a planetarium dome under a clear winter sky.',
            ],
        ];

        foreach ($collections as $collection) {
            collection::create($collection);
        }
    }
}
