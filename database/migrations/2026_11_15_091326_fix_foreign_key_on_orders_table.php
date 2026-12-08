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
            $table->dropForeign(['approved_by']);
        
            $table->unsignedBigInteger('approved_by')->nullable()->change();

            $table->foreign('approved_by')
            ->references('id')
            ->on('users')
            ->nullOnDelete();
            });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
