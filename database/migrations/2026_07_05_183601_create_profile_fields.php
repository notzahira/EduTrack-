<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Profile picture for all users
        Schema::table('admins', function (Blueprint $table) {
            $table->string('profile_picture')->nullable()->after('password');
        });
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('profile_picture')->nullable()->after('password');
        });
        Schema::table('parents', function (Blueprint $table) {
            $table->string('profile_picture')->nullable()->after('password');
            $table->string('relationship', 50)->nullable()->after('phone_number');
            $table->string('address')->nullable()->after('relationship');
            $table->string('emergency_contact_name')->nullable()->after('address');
            $table->string('emergency_contact_phone', 20)->nullable()->after('emergency_contact_name');
        });

        // Student special remarks
        Schema::create('student_remarks', function (Blueprint $table) {
            $table->id('remark_id');
            $table->foreignId('student_id')->constrained('students', 'student_id')->cascadeOnDelete();
            $table->string('added_by_role', 20);
            $table->string('added_by_name', 100);
            $table->text('remark');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_remarks');
        Schema::table('parents', function (Blueprint $table) {
            $table->dropColumn(['profile_picture','relationship','address','emergency_contact_name','emergency_contact_phone']);
        });
        Schema::table('teachers', fn($t) => $t->dropColumn('profile_picture'));
        Schema::table('admins', fn($t) => $t->dropColumn('profile_picture'));
    }
};
