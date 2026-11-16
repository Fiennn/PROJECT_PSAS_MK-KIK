<?php

use App\Models\ArShelter;
use App\Models\Fasilitas;
use App\Models\Homestay;
use App\Models\User;
use Database\Seeders\ArShelterSeeder;
use Database\Seeders\FasilitasSeeder;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('app:seed-if-empty', function () {
    if (User::count() === 0 && Homestay::count() === 0) {
        $this->info('Database awal kosong: menjalankan DatabaseSeeder...');
        $this->call('db:seed', ['--force' => true]);

        return;
    }

    if (Fasilitas::count() === 0) {
        $this->info('Tabel fasilitas kosong: menjalankan FasilitasSeeder...');
        $this->call('db:seed', ['--class' => FasilitasSeeder::class, '--force' => true]);
    }

    if (ArShelter::count() === 0) {
        $this->info('Tabel ar_shelters kosong: menjalankan ArShelterSeeder...');
        $this->call('db:seed', ['--class' => ArShelterSeeder::class, '--force' => true]);
    }
})->purpose('Isi data awal desa wisata bila tabel produksi masih kosong');
