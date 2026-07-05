<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVouchersTable extends Migration
{
    public function up()
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->unsignedBigInteger('plan_id');
            $table->string('type')->default('time');
            $table->integer('duration_minutes')->nullable();
            $table->bigInteger('data_limit_mb')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('status')->default('available');
            $table->timestamp('used_at')->nullable();
            $table->string('used_by')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->foreign('plan_id')->references('id')->on('plans')->onDelete('cascade');
            $table->index('code');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('vouchers');
    }
}
