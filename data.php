<?php
// SQLite дерекқорына қосылу (файл автоматты түрде құрылады)
$db = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Кестелерді құру (Егер олар әлі жоқ болса)
$db->exec("CREATE TABLE IF NOT EXISTS students (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    student_id TEXT UNIQUE NOT NULL,
    `group` TEXT NOT NULL
)");

$db->exec("CREATE TABLE IF NOT EXISTS grades (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    student_id INTEGER,
    subject TEXT NOT NULL,
    score INTEGER NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
)");

// Дерекқор бос болса, тесттік мәліметтерді автоматты түрде енгізу
$count = $db->query("SELECT COUNT(*) FROM students")->fetchColumn();
if ($count == 0) {
    // Студенттерді қосу
    $db->exec("INSERT INTO students (name, student_id, `group`) VALUES ('Асхат Мұратұлы', '220105', 'CS-22')");
    $db->exec("INSERT INTO students (name, student_id, `group`) VALUES ('Аружан Серікқызы', '220108', 'IS-22')");
    $db->exec("INSERT INTO students (name, student_id, `group`) VALUES ('Данияр Ахметов', '220112', 'CS-22')");

    // Бағаларды қосу
    $db->exec("INSERT INTO grades (student_id, subject, score) VALUES (1, 'PHP Web', 95)");
    $db->exec("INSERT INTO grades (student_id, subject, score) VALUES (1, 'Дерекқорлар', 88)");
    $db->exec("INSERT INTO grades (student_id, subject, score) VALUES (2, 'PHP Web', 92)");
    $db->exec("INSERT INTO grades (student_id, subject, score) VALUES (2, 'Математика', 65)");
    $db->exec("INSERT INTO grades (student_id, subject, score) VALUES (3, 'PHP Web', 45)");
}