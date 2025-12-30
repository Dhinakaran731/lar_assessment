<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique()->index();
            $table->string('name');
            $table->timestamp('invited_at')->useCurrent();
            $table->boolean('logged_in')->default(0);
            $table->timestamp('login_at')->nullable();
            $table->timestamps();
            
            $table->index(['email', 'logged_in']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('invitations');
    }
};
