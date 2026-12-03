<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0453_record', function (Blueprint $table) {
            $table->id();
            $table->string('unit_code');
            $table->string('plate_no');
            $table->boolean('delivered')->default(false);
            $table->text('run_note')->nullable();
            $table->date('opened_on')->nullable();
            $table->string('external_ref');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0453_record');
    }
};
