<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlansTable extends Migration
{
    public function up()
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('monthly');
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('speed_up')->default(0);
            $table->integer('speed_down')->default(0);
            $table->bigInteger('data_limit')->nullable();
            $table->integer('time_limit')->nullable();
            $table->integer('validity_days')->default(30);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('plans');
    }
}
