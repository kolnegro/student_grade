<?php
require_col_once __DIR__ . '/StudentRepositoryInterface.php';

class StudentRepository implements StudentRepositoryInterface 
{
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function getAllWithGrades() {
        // Барлық студенттерді алу
        $stmt = $this->db->query("SELECT * FROM students");
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Әр студенттің бағаларын қоса алып шығу
        foreach ($students as &$student) {
            $gradeStmt = $this->db->prepare("SELECT * FROM grades WHERE student_id = ?");
            $gradeStmt->execute([$student['id']]);
            $student['grades'] = $gradeStmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return $students;
    }

    public function getStats() {
        $totalStudents = $this->db->query("SELECT COUNT(*) FROM students")->fetchColumn();
        $avgScore = $this->db->query("SELECT AVG(score) FROM grades")->fetchColumn() ?? 0;
        
        // 90-нан жоғары бағасы бар студенттер саны
        $excellent = $this->db->query("SELECT COUNT(DISTINCT student_id) FROM grades WHERE score >= 90")->fetchColumn();

        return [
            'total_students' => $totalStudents,
            'average_score' => $avgScore,
            'excellent_students' => $excellent
        ];
    }
}