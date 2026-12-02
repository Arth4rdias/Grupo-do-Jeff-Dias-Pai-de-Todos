<?php
declare(strict_types=1);
namespace App\Models;

final class Collaboration extends Model
{
    public function saveInterest(int $student,int $sport,string $level,int $mentor,string $note): void
    {
        $s=$this->db->prepare('INSERT INTO interests(student_id,sport_id,experience,wants_to_help,note) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE experience=VALUES(experience),wants_to_help=VALUES(wants_to_help),note=VALUES(note)');$s->execute([$student,$sport,$level,$mentor,$note?:null]);
    }
    public function interests(): array
    {
        $s=$this->db->prepare('SELECT i.*,u.name student_name,u.class_name,s.name sport_name FROM interests i JOIN users u ON u.id=i.student_id JOIN sports s ON s.id=i.sport_id ORDER BY s.name,u.name');$s->execute();return $s->fetchAll();
    }
    public function groups(): array
    {
        $s=$this->db->prepare('SELECT g.*,a.title activity_title,u.name teacher_name,(SELECT COUNT(*) FROM training_group_members m WHERE m.group_id=g.id) members FROM training_groups g JOIN activities a ON a.id=g.activity_id JOIN users u ON u.id=g.teacher_id ORDER BY a.activity_date DESC');$s->execute();return $s->fetchAll();
    }
    public function createGroup(int $activity,int $teacher,string $name,string $desc): void { $s=$this->db->prepare('INSERT INTO training_groups(activity_id,teacher_id,name,description) VALUES(?,?,?,?)');$s->execute([$activity,$teacher,$name,$desc?:null]); }
    public function addMember(int $group,int $student,int $mentor): void { $s=$this->db->prepare('INSERT INTO training_group_members(group_id,student_id,is_mentor) VALUES(?,?,?) ON DUPLICATE KEY UPDATE is_mentor=VALUES(is_mentor)');$s->execute([$group,$student,$mentor]); }
    public function canManageGroup(int $group,int $teacher): bool { $s=$this->db->prepare('SELECT COUNT(*) FROM training_groups WHERE id=? AND teacher_id=?');$s->execute([$group,$teacher]);return (int)$s->fetchColumn()>0; }
    public function isActiveStudent(int $student): bool { $s=$this->db->prepare("SELECT COUNT(*) FROM users WHERE id=? AND role='student' AND active=1");$s->execute([$student]);return (int)$s->fetchColumn()>0; }
}
