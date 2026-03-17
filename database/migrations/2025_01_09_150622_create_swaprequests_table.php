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
        Schema::create('swaprequests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('requester_productid');
            $table->foreign('requester_productid')->references('id')->on('products')->onDelete('cascade');

            $table->unsignedBigInteger('requested_productid');
            $table->foreign('requested_productid')->references('id')->on('products')->onDelete('cascade');

            $table->integer('price');
            $table->integer('state')->default(value: 0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('swaprequests');
    }
};
