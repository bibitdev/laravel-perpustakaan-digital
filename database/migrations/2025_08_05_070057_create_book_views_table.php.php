<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('book_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->string('ip_address');
            $table->string('user_agent')->nullable();
            $table->timestamp('viewed_at');

            $table->index(['book_id', 'viewed_at']);
            $table->index(['ip_address', 'book_id', 'viewed_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('book_views');
    }
};
