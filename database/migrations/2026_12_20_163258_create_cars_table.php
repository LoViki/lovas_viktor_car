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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string( "name", 20 );
            $table->integer( "amount" );
            // lásd:
            // https://szit.hu/doku.php?id=oktatas:web:laravel:laravel_adatbazis_kezeles
            // Ha a kapcsolt tábla neve nem egyezik meg a Laravel konvencióval, megadható manuálisan is:
            // $table->foreignId( "class_id" )->constrained( "táblanév" );
            $table->foreignId( "type_id" )->constrained("types"); // ...bár itt jó a Laravel konvenció is
            $table->foreignId( "color_id" )->constrained("colors"); // ...bár itt jó a Laravel konvenció is
            // $table->timestamps(); //órán benne hagytuk, viszont nincs az óraihoz feladatkiírás, hogy össze tudjam hasonlítani ...
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
