<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ticket_escalation_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ticket_escalation_rule_id')->nullable()->constrained('ticket_escalation_rules')->nullOnDelete();
            $table->string('target_role')->default('admin');
            $table->string('trigger')->default('automatic');
            $table->unsignedInteger('recipient_count')->default(0);
            $table->json('recipient_snapshot')->nullable();
            $table->json('rule_snapshot')->nullable();
            $table->timestamp('triggered_at');
            $table->timestamps();
            $table->index(['ticket_id', 'triggered_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_escalation_events');
    }
};
