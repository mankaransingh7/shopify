<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shops', function (Blueprint $table) {
            $table->id();

            $table->string('shop_id')->nullable(); // Shopify numeric ID
            $table->string('domain')->unique();    // example: mystore.myshopify.com
            $table->string('name')->nullable();    // store name
            $table->string('email')->nullable();

            $table->string('access_token');        // permanent token
            $table->string('currency')->nullable();
            $table->string('plan')->nullable();    // basic, plus, etc.

            $table->boolean('is_active')->default(true);

            $table->timestamp('installed_at')->nullable();
            $table->timestamp('uninstalled_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
