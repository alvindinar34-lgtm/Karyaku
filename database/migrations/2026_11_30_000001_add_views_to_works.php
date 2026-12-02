<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('works', fn (Blueprint $t) => $t->unsignedInteger('views')->default(0)->after('status'));
    }
    public function down(): void
    {
        Schema::table('works', fn (Blueprint $t) => $t->dropColumn('views'));
    }
};
