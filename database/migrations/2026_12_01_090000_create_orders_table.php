<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('mode', 20);              // delivery (livraison), pickup (à emporter) ou dine_in (sur place)
            $table->string('address')->nullable();   // obligatoire seulement en livraison
            $table->unsignedTinyInteger('table_number')->nullable(); // obligatoire seulement sur place
            $table->string('phone', 20);
            $table->text('note')->nullable();
            $table->string('status', 20)->default('received');
            $table->decimal('total', 8, 2);
            $table->timestamps();
        });

        // une ligne par plat commandé : on recopie le nom et le prix du moment,
        // pour que la commande reste juste même si le plat change ou disparaît
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dish_id')->nullable()->constrained()->nullOnDelete();
            $table->string('dish_name');
            $table->decimal('unit_price', 8, 2);
            $table->unsignedInteger('quantity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
