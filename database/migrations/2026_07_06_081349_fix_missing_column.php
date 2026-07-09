<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add profile_picture to admins if missing
        if (!Schema::hasColumn('admins', 'profile_picture')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->string('profile_picture')->nullable()->after('password');
            });
        }

        // Add profile_picture to teachers if missing
        if (!Schema::hasColumn('teachers', 'profile_picture')) {
            Schema::table('teachers', function (Blueprint $table) {
                $table->string('profile_picture')->nullable()->after('password');
            });
        }

        // Add all parent extra columns if missing
        Schema::table('parents', function (Blueprint $table) {
            if (!Schema::hasColumn('parents', 'profile_picture')) {
                $table->string('profile_picture')->nullable()->after('password');
            }
            if (!Schema::hasColumn('parents', 'relationship')) {
                $table->string('relationship', 50)->nullable()->after('phone_number');
            }
            if (!Schema::hasColumn('parents', 'address')) {
                $table->string('address')->nullable();
            }
            if (!Schema::hasColumn('parents', 'emergency_contact_name')) {
                $table->string('emergency_contact_name')->nullable();
            }
            if (!Schema::hasColumn('parents', 'emergency_contact_phone', 20)) {
                $table->string('emergency_contact_phone', 20)->nullable();
            }
        });

        // Create student_remarks if missing
        if (!Schema::hasTable('student_remarks')) {
            Schema::create('student_remarks', function (Blueprint $table) {
                $table->id('remark_id');
                $table->foreignId('student_id')
                    ->constrained('students', 'student_id')->cascadeOnDelete();
                $table->string('added_by_role', 20);
                $table->string('added_by_name', 100);
                $table->text('remark');
                $table->timestamps();
            });
        }

        // Add IEP extra columns if missing
        Schema::table('ieps', function (Blueprint $table) {
            if (!Schema::hasColumn('ieps', 'diagnosis')) {
                $table->string('diagnosis')->nullable();
            }
            if (!Schema::hasColumn('ieps', 'prior_knowledge')) {
                $table->text('prior_knowledge')->nullable();
            }
            if (!Schema::hasColumn('ieps', 'ability')) {
                $table->text('ability')->nullable();
            }
            if (!Schema::hasColumn('ieps', 'medical_needs')) {
                $table->text('medical_needs')->nullable();
            }
            if (!Schema::hasColumn('ieps', 'support_needs')) {
                $table->text('support_needs')->nullable();
            }
            if (!Schema::hasColumn('ieps', 'assistive_device')) {
                $table->text('assistive_device')->nullable();
            }
            if (!Schema::hasColumn('ieps', 'curriculum')) {
                $table->string('curriculum')->nullable();
            }
            if (!Schema::hasColumn('ieps', 'focus_functional')) {
                $table->boolean('focus_functional')->default(false);
            }
            if (!Schema::hasColumn('ieps', 'focus_academic')) {
                $table->boolean('focus_academic')->default(false);
            }
            if (!Schema::hasColumn('ieps', 'main_challenge')) {
                $table->text('main_challenge')->nullable();
            }
            if (!Schema::hasColumn('ieps', 'long_term_goal')) {
                $table->text('long_term_goal')->nullable();
            }
            if (!Schema::hasColumn('ieps', 'intervention_strategy')) {
                $table->text('intervention_strategy')->nullable();
            }
            if (!Schema::hasColumn('ieps', 'achievement')) {
                $table->text('achievement')->nullable();
            }
        });
    }

    public function down(): void
    {
        // intentionally empty - safe migration
    }
};
