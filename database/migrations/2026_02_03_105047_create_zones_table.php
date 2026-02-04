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
        Schema::create('zones', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('has_row')->default(false);
            $table->integer('row_capacity')->default(0);
            $table->integer('max_rows')->default(0);
            $table->integer('max_capacity')->default(0);
            $table->timestamps();
        });

        // Default zonaları əlavə etmək
        DB::table('zones')->insert([
            ['name'=>'VIP 1', 'has_row'=>1, 'row_capacity'=>40, 'max_rows'=>5, 'max_capacity'=>200, 'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'VIP 2', 'has_row'=>1, 'row_capacity'=>40, 'max_rows'=>6, 'max_capacity'=>240,'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Ayaqüstü', 'has_row'=>0, 'row_capacity'=>0, 'max_rows'=>0, 'max_capacity'=>300,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zones');
    }
};
