<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ticket_escalation_rules', function (Blueprint $table) {
            $table->id();
            $table->string('priority');
            $table->string('category')->default('');
            $table->unsignedInteger('escalate_after_minutes');
            $table->string('target_role')->default('admin');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['priority', 'category']);
            $table->index(['is_active', 'priority', 'category']);
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('escalation_rule_id')->nullable()->after('is_escalated')
                ->constrained('ticket_escalation_rules')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropConstrainedForeignId('escalation_rule_id');
        });
        Schema::dropIfExists('ticket_escalation_rules');
    }
};
