<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Plan;
use App\Models\RadCheck;
use App\Models\RadiusAccount;
use App\Models\UserGroup;
use Illuminate\Database\Seeder;

class SampleLoginSeeder extends Seeder
{
    public function run()
    {
        $dept = Department::firstOrCreate(['code' => 'CSE'], [
            'name' => 'Computer Science',
            'type' => 'faculty',
            'is_active' => true,
        ]);

        $staffDept = Department::firstOrCreate(['code' => 'ADMIN'], [
            'name' => 'University Administration',
            'type' => 'administrative',
            'is_active' => true,
        ]);

        $studentGroup = UserGroup::firstOrCreate(['groupname' => 'students'], [
            'name' => 'Students',
            'concurrent_limit' => 2,
            'default_vlan' => '100',
            'bandwidth_profile' => '5Mbps',
            'is_active' => true,
        ]);

        $staffGroup = UserGroup::firstOrCreate(['groupname' => 'staff'], [
            'name' => 'Staff & Faculty',
            'concurrent_limit' => 5,
            'default_vlan' => '200',
            'bandwidth_profile' => '20Mbps',
            'is_active' => true,
        ]);

        $studentPlan = Plan::firstOrCreate(['name' => 'Student Monthly'], [
            'type' => 'monthly',
            'price' => 50.00,
            'speed_up' => 5120,
            'speed_down' => 10240,
            'data_limit' => 51200,
            'validity_days' => 30,
            'is_active' => true,
            'description' => '5Mbps / 10Mbps, 50GB data',
        ]);

        $staffPlan = Plan::firstOrCreate(['name' => 'Staff Monthly'], [
            'type' => 'monthly',
            'price' => 100.00,
            'speed_up' => 20480,
            'speed_down' => 40960,
            'data_limit' => 204800,
            'validity_days' => 30,
            'is_active' => true,
            'description' => '20Mbps / 40Mbps, 200GB data',
        ]);

        $this->createAccount('2024001', 'student', 'John', 'Doe', '2024001', 'pass123', $dept->id, $studentPlan->id, $studentGroup->id);
        $this->createAccount('2024002', 'student', 'Jane', 'Smith', '2024002', 'pass123', $dept->id, $studentPlan->id, $studentGroup->id);
        $this->createAccount('STF001', 'staff', 'Robert', 'Johnson', 'STF001', 'staff123', $staffDept->id, $staffPlan->id, $staffGroup->id);
        $this->createAccount('LEC001', 'staff', 'Sarah', 'Williams', 'LEC001', 'lecturer123', $dept->id, $staffPlan->id, $staffGroup->id);
        $this->createAccount('MGT001', 'staff', 'Michael', 'Brown', 'MGT001', 'mgmt123', $staffDept->id, $staffPlan->id, $staffGroup->id);

        $this->command->info('Sample login accounts created.');
    }

    private function createAccount($identifier, $type, $firstName, $lastName, $username, $password, $deptId, $planId, $groupId)
    {
        $field = $type === 'student' ? 'student_id' : 'staff_id';

        RadiusAccount::firstOrCreate(['username' => $username], [
            $field => $identifier,
            'password' => $password,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'account_type' => $type,
            'department_id' => $deptId,
            'plan_id' => $planId,
            'user_group_id' => $groupId,
            'status' => 'active',
            'balance' => 0,
            'email' => strtolower("{$firstName}.{$lastName}@campus.edu"),
            'phone' => $type === 'student' ? '0544001001' : '0244001001',
            'batch_year' => $type === 'student' ? '2024' : null,
            'program' => $type === 'student' ? 'Computer Science' : null,
        ]);

        RadCheck::firstOrCreate(
            ['username' => $username, 'attribute' => 'Cleartext-Password'],
            ['op' => ':=', 'value' => $password]
        );
    }
}
