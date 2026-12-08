<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignid('approved_by')
                ->nullable()
                ->constrained('users')
                ->nollOnDelete(); 
//ga sengaja ke migrate typo dan masuk dalam perbaikan dibagian

                $table->timestamp('approve_at')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropforeign('approved_by');
            $table->dropColumn([
                'approved_by',
                'approved_at',
            ]);
        });
    }
};
