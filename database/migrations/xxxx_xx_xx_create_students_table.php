Schema::create('students', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('student_id')->unique(); // Студент ID (нөмірі)
    $table->string('group'); // Тобы (мысалы, CS-22)
    $table->timestamps();
});