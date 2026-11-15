<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('homestay', function (Blueprint $table) {
            $table->decimal('latitude', 11, 8)->nullable()->after('alamat');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
        });

        Schema::table('ar_shelters', function (Blueprint $table) {
            $table->foreignId('id_homestay')
                ->nullable()
                ->unique()
                ->after('id_shelter')
                ->constrained('homestay', 'id_homestay')
                ->nullOnDelete();
            $table->string('kode_shelter', 32)->nullable()->unique()->after('id_homestay');
            $table->string('tipe_shelter', 30)->default('penginapan')->after('kategori');
            $table->text('deskripsi')->nullable()->after('alamat');
            $table->unsignedSmallInteger('elevasi_mdpl')->nullable()->after('longitude');
            $table->string('jam_operasional', 100)->nullable()->after('instagram');
            $table->boolean('is_aktif')->default(true)->after('is_mitra_pokdarwis');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('ar_shelters', function (Blueprint $table) {
            $table->dropForeign(['id_homestay']);
            $table->dropUnique(['id_homestay']);
            $table->dropUnique(['kode_shelter']);
            $table->dropColumn([
                'id_homestay',
                'kode_shelter',
                'tipe_shelter',
                'deskripsi',
                'elevasi_mdpl',
                'jam_operasional',
                'is_aktif',
                'created_at',
                'updated_at',
            ]);
        });

        Schema::table('homestay', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });
    }
};
