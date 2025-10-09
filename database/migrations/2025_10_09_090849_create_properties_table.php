<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePropertiesTable extends Migration
{
    public function up()
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address');
            $table->text('description')->nullable();
            $table->unsignedInteger('rooms')->default(1);
            $table->decimal('rent_amount', 10, 2)->default(0);
            $table->enum('status', ['available','occupied','maintenance'])->default('available');
            $table->string('image')->nullable(); // store path if needed
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('properties');
    }
}
