<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("CREATE TYPE user_role AS ENUM ('admin', 'satpam', 'mahasiswa')");
        DB::statement("CREATE TYPE slot_status AS ENUM ('tersedia', 'terisi', 'maintenance')");
        DB::statement("CREATE TYPE transaction_status AS ENUM ('aktif', 'selesai')");
        DB::statement("CREATE TYPE payment_method AS ENUM ('tunai', 'digital')");
        DB::statement("CREATE TYPE payment_status AS ENUM ('pending', 'sukses', 'batal')");
    }

    public function down(): void
    {
        DB::statement("DROP TYPE IF EXISTS payment_status");
        DB::statement("DROP TYPE IF EXISTS payment_method");
        DB::statement("DROP TYPE IF EXISTS transaction_status");
        DB::statement("DROP TYPE IF EXISTS slot_status");
        DB::statement("DROP TYPE IF EXISTS user_role");
    }
};