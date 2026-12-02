<?php
declare(strict_types=1);
namespace App\Models;

final class Participation extends Model
{
    public function enrollments(array $user): array
    {
        $sql='SELECT e.*,a.title,a.activity_date,a.start_time,a.location,s.name sport_name,u.name student_name,att.attended FROM enrollments e JOIN activities a ON a.id=e.activity_id JOIN sports s ON s.id=a.sport_id JOIN users u ON u.id=e.student_id LEFT JOIN attendance att ON att.enrollment_id=e.id';$params=[];
        if($user['role']==='student'){$sql.=' WHERE e.student_id=?';$params[]=(int)$user['id'];} elseif($user['role']==='teacher'){$sql.=' WHERE a.teacher_id=?';$params[]=(int)$user['id'];}
        $s=$this->db->prepare($sql.' ORDER BY a.activity_date DESC,a.start_time');$s->execute($params);return $s->fetchAll();
    }
    public function enroll(int $activity,int $student): bool
    {
        $this->db->beginTransaction();
        try {
            $s=$this->db->prepare('SELECT capacity,status,activity_date FROM activities WHERE id=? FOR UPDATE');
            $s->execute([$activity]);$a=$s->fetch();
            if(!$a||$a['status']!=='open'||$a['activity_date']<date('Y-m-d')){$this->db->rollBack();return false;}
            $check=$this->db->prepare('SELECT COUNT(*) total,COALESCE(SUM(student_id=?),0) already FROM enrollments WHERE activity_id=? AND status="enrolled"');$check->execute([$student,$activity]);$count=$check->fetch();
            if(!(int)$count['already']&&(int)$count['total']>=(int)$a['capacity']){$this->db->rollBack();return false;}
            $save=$this->db->prepare('INSERT INTO enrollments(activity_id,student_id,status) VALUES(?,?,"enrolled") ON DUPLICATE KEY UPDATE status="enrolled"');$save->execute([$activity,$student]);
            $this->db->commit();return true;
        } catch(\Throwable $e) { if($this->db->inTransaction())$this->db->rollBack();throw $e; }
    }
    public function cancel(int $activity,int $student): void { $s=$this->db->prepare('UPDATE enrollments SET status="cancelled" WHERE activity_id=? AND student_id=?');$s->execute([$activity,$student]); }
    public function attendance(int $enrollment,int $attended,string $note,int $teacher): void
    {
        $s=$this->db->prepare('INSERT INTO attendance(enrollment_id,attended,note,marked_by) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE attended=VALUES(attended),note=VALUES(note),marked_by=VALUES(marked_by),marked_at=CURRENT_TIMESTAMP');$s->execute([$enrollment,$attended,$note?:null,$teacher]);
    }
    public function canMark(int $enrollment,int $teacher): bool { $s=$this->db->prepare('SELECT COUNT(*) FROM enrollments e JOIN activities a ON a.id=e.activity_id WHERE e.id=? AND a.teacher_id=?');$s->execute([$enrollment,$teacher]);return (int)$s->fetchColumn()>0; }
    public function summary(): array
    {
        $counts=[];foreach(['students'=>"SELECT COUNT(*) FROM users WHERE role='student' AND active=1",'sports'=>'SELECT COUNT(*) FROM sports WHERE active=1','activities'=>"SELECT COUNT(*) FROM activities WHERE status IN ('open','closed') AND activity_date>=CURDATE()",'enrollments'=>"SELECT COUNT(*) FROM enrollments WHERE status='enrolled'"] as $key=>$sql){$s=$this->db->prepare($sql);$s->execute();$counts[$key]=(int)$s->fetchColumn();}return $counts;
    }
}
