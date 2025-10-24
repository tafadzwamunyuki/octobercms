<?php namespace Tafadzwa\Gaming\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateTafadzwaGaming extends Migration
{
    public function up()
    {
        Schema::create('tafadzwa_gaming_', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('name');
            $table->string('genre')->nullable();
            $table->integer('year');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('tafadzwa_gaming_');
    }
}
