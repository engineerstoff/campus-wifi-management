<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCampusNetworkTables extends Migration
{
    public function up()
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('type')->default('faculty');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('user_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('groupname')->unique();
            $table->string('description')->nullable();
            $table->integer('concurrent_limit')->default(2);
            $table->string('default_vlan')->nullable();
            $table->string('bandwidth_profile')->nullable();
            $table->string('session_timeout')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ssid_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('ssid');
            $table->string('vlan')->nullable();
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('user_devices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('radius_account_id');
            $table->string('mac_address');
            $table->string('device_name')->nullable();
            $table->string('device_type')->nullable();
            $table->string('os')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('approved_at')->nullable();
            $table->string('approved_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['radius_account_id', 'mac_address']);
            $table->foreign('radius_account_id')->references('id')->on('radius_accounts')->onDelete('cascade');
        });

        Schema::table('radius_accounts', function (Blueprint $table) {
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_group_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('radius_accounts', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropForeign(['user_group_id']);
            $table->dropColumn(['department_id', 'user_group_id']);
        });
        Schema::dropIfExists('user_devices');
        Schema::dropIfExists('ssid_profiles');
        Schema::dropIfExists('user_groups');
        Schema::dropIfExists('departments');
    }
}
