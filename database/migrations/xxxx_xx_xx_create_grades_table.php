Schema::create('grades', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained()->onDelete('cascade');
    $table->string('subject'); // Пән атауы
    $table->integer('score'); // Баға (0-100 аралығында)
    $table->string('type'); // Сабақ түрі: Аралық бақылау, Емтихан т.б.
    $table->timestamps();
});