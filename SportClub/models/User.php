<?php
declare(strict_types=1);
namespace App\Models;

final class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        $s=$this->db->prepare('SELECT * FROM users WHERE email=? AND active=1'); $s->execute([$email]); return $s->fetch() ?: null;
    }
    public function count(): int { $s=$this->db->prepare('SELECT COUNT(*) FROM users');$s->execute();return (int)$s->fetchColumn(); }
    public function create(string $name,string $email,string $password,string $role,string $class): void
    {
        $s=$this->db->prepare('INSERT INTO users(name,email,password_hash,role,class_name) VALUES(?,?,?,?,?)');
        $s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role,$class ?: null]);
    }
    public function all(): array { $s=$this->db->prepare('SELECT u.id,u.name,u.email,u.role,u.class_name,u.active,u.created_at,((SELECT COUNT(*) FROM activities a WHERE a.teacher_id=u.id)+(SELECT COUNT(*) FROM sports sp WHERE sp.created_by=u.id)+(SELECT COUNT(*) FROM enrollments e WHERE e.student_id=u.id)+(SELECT COUNT(*) FROM attendance at WHERE at.marked_by=u.id)+(SELECT COUNT(*) FROM interests i WHERE i.student_id=u.id)+(SELECT COUNT(*) FROM training_groups g WHERE g.teacher_id=u.id)+(SELECT COUNT(*) FROM training_group_members gm WHERE gm.student_id=u.id)) linked_count FROM users u ORDER BY u.name');$s->execute();return $s->fetchAll(); }
    public function find(int $id): ?array { $s=$this->db->prepare('SELECT id,name,email,role,class_name,active FROM users WHERE id=?');$s->execute([$id]);return $s->fetch()?:null; }
    public function updateProfile(int $id,string $name,string $email,string $class): void { $s=$this->db->prepare('UPDATE users SET name=?,email=?,class_name=? WHERE id=?');$s->execute([$name,$email,$class?:null,$id]); }
    public function updateActive(int $id,int $active): void { $s=$this->db->prepare('UPDATE users SET active=? WHERE id=?'); $s->execute([$active,$id]); }
    public function hasLinkedRecords(int $id): bool { $s=$this->db->prepare('SELECT (SELECT COUNT(*) FROM activities WHERE teacher_id=?)+(SELECT COUNT(*) FROM sports WHERE created_by=?)+(SELECT COUNT(*) FROM enrollments WHERE student_id=?)+(SELECT COUNT(*) FROM attendance WHERE marked_by=?)+(SELECT COUNT(*) FROM interests WHERE student_id=?)+(SELECT COUNT(*) FROM training_groups WHERE teacher_id=?)+(SELECT COUNT(*) FROM training_group_members WHERE student_id=?)');$s->execute(array_fill(0,7,$id));return (int)$s->fetchColumn()>0; }
    public function delete(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $queries = [
                ['DELETE FROM training_group_members WHERE student_id=? OR group_id IN (SELECT id FROM training_groups WHERE teacher_id=? OR activity_id IN (SELECT id FROM activities WHERE teacher_id=? OR sport_id IN (SELECT id FROM sports WHERE created_by=?)))', [$id,$id,$id,$id]],
                ['DELETE FROM attendance WHERE marked_by=? OR enrollment_id IN (SELECT id FROM enrollments WHERE student_id=? OR activity_id IN (SELECT id FROM activities WHERE teacher_id=? OR sport_id IN (SELECT id FROM sports WHERE created_by=?)))', [$id,$id,$id,$id]],
                ['DELETE FROM enrollments WHERE student_id=? OR activity_id IN (SELECT id FROM activities WHERE teacher_id=? OR sport_id IN (SELECT id FROM sports WHERE created_by=?))', [$id,$id,$id]],
                ['DELETE FROM interests WHERE student_id=? OR sport_id IN (SELECT id FROM sports WHERE created_by=?)', [$id,$id]],
                ['DELETE FROM training_groups WHERE teacher_id=? OR activity_id IN (SELECT id FROM activities WHERE teacher_id=? OR sport_id IN (SELECT id FROM sports WHERE created_by=?))', [$id,$id,$id]],
                ['DELETE FROM activities WHERE teacher_id=? OR sport_id IN (SELECT id FROM sports WHERE created_by=?)', [$id,$id]],
                ['DELETE FROM sports WHERE created_by=?', [$id]],
                ['DELETE FROM users WHERE id=?', [$id]],
            ];
            foreach ($queries as [$sql, $params]) { $s=$this->db->prepare($sql);$s->execute($params); }
            $this->db->commit();
        } catch (\Throwable $e) { if($this->db->inTransaction())$this->db->rollBack();throw $e; }
    }
    public function isActiveTeacher(int $id): bool { $s=$this->db->prepare("SELECT COUNT(*) FROM users WHERE id=? AND role='teacher' AND active=1");$s->execute([$id]);return (int)$s->fetchColumn()>0; }
}
