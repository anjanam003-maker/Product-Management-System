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
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('cat_create');
            $table->string('cat_view');
            $table->string('cat_edit');
            $table->string('cat_delete');
            $table->string('prdct_create');
            $table->string('prdct_view');
            $table->string('prdct_edit');
            $table->string('prdct_delete');
            $table->string('user_add');
            $table->string('user_view');
            $table->string('user_edit');
            $table->string('user_delete');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
