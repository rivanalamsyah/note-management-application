<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->boolean('is_completed')->default(false)->after('is_pinned');
            $table->boolean('is_archived')->default(false)->after('is_completed');
            $table->integer('views')->default(0)->after('is_archived');
        });
    }

    public function down()
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn(['is_completed', 'is_archived', 'views']);
        });
    }
};