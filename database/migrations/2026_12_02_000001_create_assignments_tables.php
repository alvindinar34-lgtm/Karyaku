<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Tugas dari guru (kategori memakai tabel categories yang sudah ada)
        Schema::create('assignments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('category_id')->constrained();
            $t->string('title');
            $t->text('description');
            $t->string('reference_file')->nullable();
            $t->dateTime('deadline');
            $t->boolean('allow_late')->default(false);      // boleh kumpul/perbarui setelah deadline
            $t->boolean('is_published')->default(false);
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });
        // Kriteria penilaian per tugas (bobot total 100)
        Schema::create('assignment_criteria', function (Blueprint $t) {
            $t->id();
            $t->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->unsignedTinyInteger('weight');
        });
        // Target penerima: kelas, semua kelas ('*'), atau siswa tertentu
        Schema::create('assignment_targets', function (Blueprint $t) {
            $t->id();
            $t->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $t->string('kelas')->nullable();
            $t->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
        });
        // Satu siswa hanya punya satu pengumpulan aktif per tugas
        Schema::create('assignment_submissions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $t->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $t->string('file_path');
            $t->text('note')->nullable();
            $t->timestamp('submitted_at');
            $t->boolean('is_late')->default(false);
            $t->decimal('final_score', 5, 2)->nullable();
            $t->text('feedback')->nullable();
            $t->timestamp('graded_at')->nullable();
            $t->timestamps();
            $t->unique(['assignment_id', 'student_id']);
        });
        Schema::create('assignment_scores', function (Blueprint $t) {
            $t->id();
            $t->foreignId('submission_id')->constrained('assignment_submissions')->cascadeOnDelete();
            $t->foreignId('criterion_id')->constrained('assignment_criteria')->cascadeOnDelete();
            $t->unsignedTinyInteger('score');
            $t->unique(['submission_id', 'criterion_id']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('assignment_scores'); Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignment_targets'); Schema::dropIfExists('assignment_criteria'); Schema::dropIfExists('assignments');
    }
};
