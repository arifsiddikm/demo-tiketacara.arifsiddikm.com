<?php
// database/migrations/2024_01_01_000006_alter_testimonials_add_status.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            // Make event_id nullable (testimoni bisa umum atau terkait event)
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('set null')->after('event_id');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null')->after('order_id');
            $table->string('reviewer_email')->nullable()->after('name');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('is_active');
            $table->timestamp('approved_at')->nullable()->after('status');

            // Change event_id to nullable
            $table->foreignId('event_id')->nullable()->change();
            // is_active now driven by status=approved, keep for backward compat
            $table->boolean('is_active')->default(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropColumn(['order_id', 'user_id', 'reviewer_email', 'status', 'approved_at']);
        });
    }
};
