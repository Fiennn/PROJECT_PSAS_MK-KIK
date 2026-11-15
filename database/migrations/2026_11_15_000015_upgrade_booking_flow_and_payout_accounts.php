<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('homestay', function (Blueprint $table) {
            if (! Schema::hasColumn('homestay', 'nama_bank')) {
                $table->string('nama_bank', 60)->nullable();
            }
            if (! Schema::hasColumn('homestay', 'nomor_rekening')) {
                $table->string('nomor_rekening', 50)->nullable();
            }
            if (! Schema::hasColumn('homestay', 'atas_nama_rekening')) {
                $table->string('atas_nama_rekening', 100)->nullable();
            }
            if (! Schema::hasColumn('homestay', 'nomor_ewallet')) {
                $table->string('nomor_ewallet', 50)->nullable();
            }
        });

        Schema::table('booking', function (Blueprint $table) {
            if (! Schema::hasColumn('booking', 'batas_bayar_at')) {
                $table->timestamp('batas_bayar_at')->nullable();
            }
            if (! Schema::hasColumn('booking', 'checked_in_at')) {
                $table->timestamp('checked_in_at')->nullable();
            }
            if (! Schema::hasColumn('booking', 'catatan_tamu')) {
                $table->text('catatan_tamu')->nullable();
            }
            if (! Schema::hasColumn('booking', 'catatan_penolakan')) {
                $table->text('catatan_penolakan')->nullable();
            }
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            if (! Schema::hasColumn('pembayaran', 'catatan_penolakan')) {
                $table->text('catatan_penolakan')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $cols = array_filter(['catatan_penolakan'], fn (string $c) => Schema::hasColumn('pembayaran', $c));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('booking', function (Blueprint $table) {
            $cols = array_filter(
                ['batas_bayar_at', 'checked_in_at', 'catatan_tamu', 'catatan_penolakan'],
                fn (string $c) => Schema::hasColumn('booking', $c)
            );
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('homestay', function (Blueprint $table) {
            $cols = array_filter(
                ['nama_bank', 'nomor_rekening', 'atas_nama_rekening', 'nomor_ewallet'],
                fn (string $c) => Schema::hasColumn('homestay', $c)
            );
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
