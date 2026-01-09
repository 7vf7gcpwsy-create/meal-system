<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 員工資料表 (對應原系統的 empl 表)
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('emplno', 20)->unique()->comment('員工工號');
            $table->string('emplnm', 50)->comment('員工姓名');
            $table->string('depano', 20)->comment('部門編號');
            $table->string('depanm', 50)->comment('部門名稱');
            $table->boolean('is_active')->default(true)->comment('是否在職');
            $table->timestamps();

            $table->index('depano');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
