<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deck_id')->constrained()->cascadeOnDelete();
            $table->text('front');
            $table->text('back');
            $table->string('reading')->nullable();

            // SRS Algorithm Fields
            $table->integer('interval')->default(0); // Days
            $table->integer('repetition')->default(0);
            $table->decimal('ease_factor', 5, 2)->default(2.5);
            $table->timestamp('next_review_at')->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
