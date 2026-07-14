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
        Schema::create('dpb_virtualcomponents_model_component', function (Blueprint $table) {
            $table->id();
            $table->string('serial_number');
            $table->unsignedBigInteger('task_item_id')->unique();
            $table->string('component_type_id')->index();
            $table->string('component_type_title')->index();
            $table->string('vehicle_code')->nullable()->index();
            $table->unsignedBigInteger('vehicle_model_id')->index();
            $table->string('vehicle_model_title');
            $table->unsignedBigInteger('slot_id')->index();
            $table->unsignedInteger('slot_position');
            $table->string('slot_section');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dpb_virtualcomponents_model_component');
    }
};
