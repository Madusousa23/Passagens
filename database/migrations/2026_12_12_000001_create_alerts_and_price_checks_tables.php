<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->uuid('token')->unique();
            $table->string('email')->index();
            $table->string('origin', 3);
            $table->string('destination', 3);
            $table->date('date_from');
            $table->date('date_to');
            $table->decimal('target_price', 10, 2);
            $table->unsignedTinyInteger('margin_percent')->default(5);
            $table->string('currency', 3)->default('BRL');
            $table->string('status', 12)->default('active')->index(); // active | cancelled | expired
            $table->decimal('last_price', 10, 2)->nullable();
            $table->decimal('lowest_price', 10, 2)->nullable();
            $table->timestamp('last_checked_at')->nullable();
            $table->decimal('last_notified_price', 10, 2)->nullable();
            $table->timestamp('last_notified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('price_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alert_id')->constrained()->cascadeOnDelete();
            $table->decimal('price', 10, 2);
            $table->string('currency', 3);
            $table->date('departure_date')->nullable();
            $table->text('link')->nullable();
            $table->timestamp('checked_at')->useCurrent();
            $table->index(['alert_id', 'checked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_checks');
        Schema::dropIfExists('alerts');
    }
};
