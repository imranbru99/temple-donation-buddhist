<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dana_gifts', function (Blueprint $table) {
            $table->id();
            $table->string('donor_name');
            $table->date('given_on')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('purpose');
            $table->string('center_name');
            $table->boolean('receipt')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dana_gifts');
    }
};
