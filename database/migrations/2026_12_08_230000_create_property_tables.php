<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('purpose');
            $table->string('type');
            $table->string('city');
            $table->string('district');
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('land_area')->nullable();
            $table->unsignedInteger('building_area')->nullable();
            $table->unsignedTinyInteger('bedrooms')->default(0);
            $table->unsignedTinyInteger('bathrooms')->default(0);
            $table->string('certificate')->nullable();
            $table->text('description');
            $table->json('photos')->nullable();
            $table->string('status')->default('available');
            $table->boolean('featured')->default(false);
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
        });

        Schema::create('favorites', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->primary(['user_id', 'listing_id']);
        });

        Schema::create('viewings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('time', 5);
            $table->string('phone');
            $table->string('note')->nullable();
            $table->string('status')->default('pending');
            $table->string('agent_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('viewings');
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('listings');
    }
};
