<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 搭伙記錄表 (對應原系統的 meals 表)
     */
    public function up(): void
    {
        Schema::create('meals', function (Blueprint $table) {
            $table->id();
            $table->date('mdate')->comment('搭伙日期');
            $table->string('emplno', 20)->comment('員工工號');
            $table->enum('mfee', ['自', '加', '值'])->default('自')->comment('餐費類型：自費/加班/值班');
            $table->enum('mtype', ['午', '晚'])->comment('餐別：午餐/晚餐');
            $table->enum('mealid', ['葷', '素', '泰'])->default('葷')->comment('餐型：葷食/素食/泰餐');
            $table->tinyInteger('mealnm')->default(1)->comment('數量');
            $table->enum('mwhere', ['地下室', '現場', '宿舍', '虎溪廠', '虎溪宿舍', '守衛室'])->default('地下室')->comment('用餐地點');
            $table->timestamps();

            // 複合唯一鍵：日期+工號+餐別
            $table->unique(['mdate', 'emplno', 'mtype'], 'meals_unique');

            $table->index('mdate');
            $table->index('emplno');

            $table->foreign('emplno')->references('emplno')->on('employees')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meals');
    }
};
