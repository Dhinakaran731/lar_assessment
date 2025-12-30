<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('user_assessments', function (Blueprint $table) {
            $table->decimal('ai_score', 5, 2)->nullable()->after('score');      
        });
    }

    public function down()
    {
        Schema::table('user_assessments', function (Blueprint $table) {
            $table->dropColumn(['ai_score']);
        });
    }
};
