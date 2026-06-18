<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Deprecated: authorization uses users.role only (see add_role_and_status migration).
    }

    public function down(): void
    {
        //
    }
};
