<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBandwidthTrackingsTable extends Migration
{
    public function up()
    {
        Schema::create('bandwidth_trackings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('radius_account_id');
            $table->date('date');
            $table->bigInteger('download_bytes')->default(0);
            $table->bigInteger('upload_bytes')->default(0);
            $table->bigInteger('total_bytes')->default(0);
            $table->timestamps();
            $table->foreign('radius_account_id')->references('id')->on('radius_accounts')->onDelete('cascade');
            $table->unique(['radius_account_id', 'date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('bandwidth_trackings');
    }
}
