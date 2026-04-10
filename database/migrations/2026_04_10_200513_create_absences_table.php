public function up(): void
{
    Schema::create('absences', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('class_id')->nullable()->constrained()->nullOnDelete();
        $table->date('absence_date');
        $table->enum('status', ['present', 'absent', 'late', 'excused'])->default('present');
        $table->foreignId('recorded_by')->constrained('users')->nullOnDelete();
        $table->timestamps();

        // منع تكرار تسجيل الغياب لنفس التلميذ في نفس اليوم
        $table->unique(['user_id', 'absence_date']);
    });
}
