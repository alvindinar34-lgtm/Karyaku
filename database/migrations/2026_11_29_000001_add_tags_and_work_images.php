<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('work_images', function (Blueprint $t) {      // gambar tambahan selain sampul
            $t->id();
            $t->foreignId('work_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->timestamps();
        });
        Schema::create('tags', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
        });
        Schema::create('tag_work', function (Blueprint $t) {
            $t->foreignId('work_id')->constrained()->cascadeOnDelete();
            $t->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $t->primary(['work_id', 'tag_id']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('tag_work'); Schema::dropIfExists('tags'); Schema::dropIfExists('work_images');
    }
};
