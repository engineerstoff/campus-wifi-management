<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNasTable extends Migration
{
    public function up()
    {
        Schema::create('nas', function (Blueprint $table) {
            $table->id();
            $table->string('nasname')->unique();
            $table->string('shortname')->nullable();
            $table->string('type')->default('mikrotik');
            $table->string('secret');
            $table->string('api_port')->default('8728');
            $table->string('api_username')->nullable();
            $table->string('api_password')->nullable();
            $table->string('community')->nullable();
            $table->string('description')->nullable();
            $table->string('building')->nullable();
            $table->string('floor')->nullable();
            $table->ipAddress('server')->nullable();
            $table->ipAddress('client_ip')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('nas');
    }
}
