public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->enum('role', ['director', 'guard', 'teacher', 'student'])->default('student');
        $table->foreignId('class_id')->nullable()->constrained()->nullOnDelete();
        $table->string('phone')->nullable();
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['class_id']);
        $table->dropColumn(['role', 'class_id', 'phone']);
    });
}
