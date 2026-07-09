<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ieps', function (Blueprint $table) {
            $table->string('diagnosis')->nullable()->after('communication_goal');
            $table->text('prior_knowledge')->nullable()->after('diagnosis');
            $table->text('ability')->nullable()->after('prior_knowledge');
            $table->text('medical_needs')->nullable()->after('ability');
            $table->text('support_needs')->nullable()->after('medical_needs');
            $table->text('assistive_device')->nullable()->after('support_needs');
            $table->string('curriculum')->nullable()->after('assistive_device');
            $table->boolean('focus_functional')->default(false)->after('curriculum');
            $table->boolean('focus_academic')->default(false)->after('focus_functional');
            $table->text('main_challenge')->nullable()->after('focus_academic');
            $table->text('long_term_goal')->nullable()->after('main_challenge');
            $table->text('intervention_strategy')->nullable()->after('long_term_goal');
            $table->text('achievement')->nullable()->after('intervention_strategy');
        });
    }

    public function down(): void
    {
        Schema::table('ieps', function (Blueprint $table) {
            $table->dropColumn(['diagnosis','prior_knowledge','ability','medical_needs','support_needs',
                'assistive_device','curriculum','focus_functional','focus_academic',
                'main_challenge','long_term_goal','intervention_strategy','achievement']);
        });
    }
};
