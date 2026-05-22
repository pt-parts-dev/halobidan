<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // no-op: id_ref sudah dipensiunkan, seluruh relasi operasional memakai kolom id (UUID).
    }

    public function down(): void
    {
        // no-op
    }
};
