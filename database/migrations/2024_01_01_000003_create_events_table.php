<?php
// database/migrations/2024_01_01_000003_create_events_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('thumbnail')->nullable();
            $table->string('banner')->nullable();
            $table->string('city');
            $table->string('province')->nullable();
            $table->text('address');
            $table->string('venue_name');
            $table->dateTime('event_start');
            $table->dateTime('event_end');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->enum('status', ['draft', 'published', 'cancelled', 'completed'])->default('draft');
            $table->string('organizer_name')->nullable();
            $table->string('organizer_logo')->nullable();
            $table->string('tags')->nullable();
            $table->integer('max_attendees')->default(0);
            $table->timestamps();
        });

        Schema::create('speakers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('title')->nullable();
            $table->string('photo')->nullable();
            $table->text('bio')->nullable();
            $table->string('linkedin')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->integer('quota')->default(100);
            $table->integer('sold')->default(0);
            $table->dateTime('sale_start');
            $table->dateTime('sale_end');
            $table->boolean('is_active')->default(true);
            $table->enum('type', ['regular', 'vip', 'vvip', 'free', 'early_bird'])->default('regular');
            $table->integer('max_per_order')->default(10);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('avatar')->nullable();
            $table->string('title')->nullable();
            $table->text('content');
            $table->integer('rating')->default(5);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('speakers');
        Schema::dropIfExists('events');
    }
};
