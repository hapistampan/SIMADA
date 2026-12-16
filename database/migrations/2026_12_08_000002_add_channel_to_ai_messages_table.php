<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_messages', function (Blueprint $table) {
            $table->string('channel', 30)->default('chat')->after('user_id');
            $table->boolean('is_archived')->default(false)->after('model_tier');
            $table->index(['user_id', 'channel', 'is_archived', 'created_at'], 'ai_messages_user_channel_idx');
        });
    }

    public function down(): void
    {
        Schema::table('ai_messages', function (Blueprint $table) {
            $table->dropIndex('ai_messages_user_channel_idx');
            $table->dropColumn(['channel', 'is_archived']);
        });
    }
};
