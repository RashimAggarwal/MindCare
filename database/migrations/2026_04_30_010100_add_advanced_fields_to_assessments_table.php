<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assessments', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('test_type')->default('depression')->after('user_id');
            $table->text('summary')->nullable()->after('level');
            $table->json('guidance')->nullable()->after('summary');
            $table->boolean('is_anonymous')->default(false)->after('guidance');
        });
    }

    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['test_type', 'summary', 'guidance', 'is_anonymous']);
        });
    }
};
