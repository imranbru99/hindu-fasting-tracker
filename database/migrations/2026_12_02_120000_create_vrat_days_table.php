<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vrat_days', function (Blueprint $table) {
            $table->id();
            $table->string('vrat_name');
            $table->date('kept_on')->nullable();
            $table->string('allowed_food');
            $table->boolean('kept')->default(false);
            $table->string('until_hour');
            $table->string('vrata_type');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vrat_days');
    }
};
