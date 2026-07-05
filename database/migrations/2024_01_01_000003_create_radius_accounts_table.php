<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRadiusAccountsTable extends Migration
{
    public function up()
    {
        Schema::create('radius_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('student_id')->nullable()->unique();
            $table->string('staff_id')->nullable()->unique();
            $table->string('password')->nullable();
            $table->foreignId('plan_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('nas_id')->nullable()->constrained()->nullOnDelete();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('account_type')->default('student');
            $table->string('status')->default('active');
            $table->decimal('balance', 10, 2)->default(0);
            $table->decimal('credit_limit', 10, 2)->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('last_login')->nullable();
            $table->timestamp('last_logout')->nullable();
            $table->bigInteger('total_data_used')->default(0);
            $table->bigInteger('total_time_used')->default(0);
            $table->boolean('is_online')->default(false);
            $table->string('ip_address')->nullable();
            $table->string('mac_address')->nullable();
            $table->string('batch_year')->nullable();
            $table->string('program')->nullable();
            $table->string('room_number')->nullable();
            $table->string('building')->nullable();
            $table->string('id_card_number')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->text('notes')->nullable();
            $table->text('registration_details')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('radcheck', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->string('attribute');
            $table->string('op')->default('==');
            $table->string('value');
            $table->timestamps();
            $table->index('username');
        });

        Schema::create('radacct', function (Blueprint $table) {
            $table->id();
            $table->string('acctsessionid')->nullable();
            $table->string('acctuniqueid')->unique()->nullable();
            $table->string('username');
            $table->string('groupname')->default('');
            $table->string('realm')->nullable();
            $table->string('nasipaddress')->nullable();
            $table->string('nasportid')->nullable();
            $table->string('nasporttype')->nullable();
            $table->dateTime('acctstarttime')->nullable();
            $table->dateTime('acctstoptime')->nullable();
            $table->integer('acctsessiontime')->nullable();
            $table->string('acctauthentic')->nullable();
            $table->bigInteger('acctinputoctets')->default(0);
            $table->bigInteger('acctoutputoctets')->default(0);
            $table->string('acctterminatecause')->nullable();
            $table->string('servicetype')->nullable();
            $table->string('framedprotocol')->nullable();
            $table->string('framedipaddress')->nullable();
            $table->string('calledstationid')->nullable();
            $table->string('callingstationid')->nullable();
            $table->index('username');
            $table->index('nasipaddress');
            $table->index('acctstarttime');
            $table->index('acctstoptime');
        });

        Schema::create('radusergroup', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->string('groupname');
            $table->integer('priority')->default(1);
            $table->index('username');
            $table->index('groupname');
        });
    }

    public function down()
    {
        Schema::dropIfExists('radusergroup');
        Schema::dropIfExists('radacct');
        Schema::dropIfExists('radcheck');
        Schema::dropIfExists('radius_accounts');
    }
}
