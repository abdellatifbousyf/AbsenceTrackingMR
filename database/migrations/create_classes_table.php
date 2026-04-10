public function up(): void
{
    Schema::create('classes', function (Blueprint $table) {
        $table->id();
        $table->string('name');       // مثال: الأولى إعدادي أ
        $table->string('level');      // مثال: إعدادي / ثانوي
        $table->timestamps();
    });
}
