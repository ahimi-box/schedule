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
        Schema::create('schedules', function (Blueprint $table) {
            //bigIncrementsは自動で連番が割り振られていく
            $table->bigIncrements('id');
            $table->datetime('start')->comment('開始日時');
            $table->datetime('end')->nullable()->comment('終了日時');
            $table->string('title')->nullable()->comment('件名');
            $table->string('place')->nullable()->comment('場所');
            $table->text('content')->nullable()->comment('内容');
            $table->string('textColor')->nullable()->comment(' 文字色');
            $table->string('color')->nullable()->comment('背景色');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
