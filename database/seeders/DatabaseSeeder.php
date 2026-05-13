<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destination;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = [
            [
                'name' => 'Ekowisata Mangrove Wonorejo',
                'slug' => Str::slug('Ekowisata Mangrove Wonorejo'),
                'category' => 'wisata',
                'description' => 'Kawasan konservasi alam hutan bakau di pantai timur Surabaya. Cocok untuk healing dan wisata edukasi alam bersama keluarga.',
                'short_desc' => 'Kawasan konservasi alam hutan bakau di pantai timur Surabaya.',
                'cover_image' => 'default-mangrove.jpg', // Abaikan dulu jika gambarnya nanti tidak muncul (broken)
                'maps_url' => 'https://maps.google.com/?q=mangrove+wonorejo',
                'price' => 25000,
                'is_active' => 1,
            ],
            [
                'name' => 'Monumen Tugu Pahlawan',
                'slug' => Str::slug('Monumen Tugu Pahlawan'),
                'category' => 'wisata',
                'description' => 'Ikon Kota Pahlawan untuk mengenang jasa para pahlawan yang gugur pada peristiwa 10 November 1945. Terdapat museum sejarah di bawah tanah.',
                'short_desc' => 'Ikon Kota Pahlawan Surabaya dengan museum sejarah bawah tanah.',
                'cover_image' => 'default-tugu.jpg',
                'maps_url' => 'https://maps.google.com/?q=tugu+pahlawan',
                'price' => 10000,
                'is_active' => 1,
            ],
            [
                'name' => 'Soto Ambengan Pak Sadi',
                'slug' => Str::slug('Soto Ambengan Pak Sadi'),
                'category' => 'kuliner',
                'description' => 'Soto ayam khas Surabaya dengan koya yang sangat gurih dan nikmat. Tempat makan legendaris yang wajib dicoba saat mampir ke kota ini.',
                'short_desc' => 'Soto ayam legendaris khas Surabaya dengan taburan koya gurih.',
                'cover_image' => 'default-soto.jpg',
                'maps_url' => 'https://maps.google.com/?q=soto+ambengan',
                'price' => 35000,
                'is_active' => 1,
            ],
        ];

        foreach ($destinations as $item) {
            Destination::create($item);
        }
    }
}