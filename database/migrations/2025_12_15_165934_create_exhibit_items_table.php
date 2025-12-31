<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('exhibit_items', function (Blueprint $table) {
            $table->id(); // idexhibit_items
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->foreignId('exhibit_id')->constrained('exhibits')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('exhibit_items');
    }
};
