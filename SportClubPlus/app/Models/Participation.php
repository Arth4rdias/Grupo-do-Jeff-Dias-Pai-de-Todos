<?php
declare(strict_types=1);
namespace App\Models;

final class Participation extends Model
{
    public function enrollments(array $user): array
    {
        $sql='SELECT e.*,a.title,a.activity_date,a.start_time,a.location,s.name sport_name,u.name student_name,att.attended FROM enrollments e JOIN activities a ON a.id=e.activity_id JOIN sports s ON s.id=a.sport_id JOIN users u ON u.id=e.student_id LEFT JOIN attendance att ON att.enrollment_id=e.id';
        if($user['role']==='student')$sql.=' WHERE e.student_id='.(int)$user['id']; elseif($user['role']==='teacher')$sql.=' WHERE a.teacher_id='.(int)$user['id'];
        return $this->db->query($sql.' ORDER BY a.activity_date DESC,a.start_time')->fetchAll();
    }
    public function enroll(int $activity,int $student): void
    {
        $s=$this->db->prepare('INSERT INTO enrollments(activity_id,student_id,status) VALUES(?,?,"enrolled") ON DUPLICATE KEY UPDATE status="enrolled"');$s->execute([$activity,$student]);
    }
    public function cancel(int $activity,int $student): void { $s=$this->db->prepare('UPDATE enrollments SET status="cancelled" WHERE activity_id=? AND student_id=?');$s->execute([$activity,$student]); }
    public function attendance(int $enrollment,int $attended,string $note,int $teacher): void
    {
        $s=$this->db->prepare('INSERT INTO attendance(enrollment_id,attended,note,marked_by) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE attended=VALUES(attended),note=VALUES(note),marked_by=VALUES(marked_by),marked_at=CURRENT_TIMESTAMP');$s->execute([$enrollment,$attended,$note?:null,$teacher]);
    }
    public function canMark(int $enrollment,int $teacher): bool { $s=$this->db->prepare('SELECT COUNT(*) FROM enrollments e JOIN activities a ON a.id=e.activity_id WHERE e.id=? AND a.teacher_id=?');$s->execute([$enrollment,$teacher]);return (int)$s->fetchColumn()>0; }
    public function summary(): array
    {
        return [
            'students'=>(int)$this->db->query("SELECT COUNT(*) FROM users WHERE role='student' AND active=1")->fetchColumn(),
            'sports'=>(int)$this->db->query('SELECT COUNT(*) FROM sports WHERE active=1')->fetchColumn(),
            'activities'=>(int)$this->db->query("SELECT COUNT(*) FROM activities WHERE status IN ('open','closed') AND activity_date>=CURDATE()")->fetchColumn(),
            'enrollments'=>(int)$this->db->query("SELECT COUNT(*) FROM enrollments WHERE status='enrolled'")->fetchColumn(),
        ];
    }
}
