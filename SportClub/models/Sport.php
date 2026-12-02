<?php
declare(strict_types=1);
namespace App\Models;

final class Sport extends Model
{
    public function all(bool $activeOnly=false): array
    {
        $s=$this->db->prepare('SELECT s.*,u.name creator,(SELECT COUNT(*) FROM activities a WHERE a.sport_id=s.id) activity_count,(SELECT COUNT(*) FROM interests i WHERE i.sport_id=s.id) interest_count FROM sports s JOIN users u ON u.id=s.created_by '.($activeOnly?'WHERE s.active=1 ':'').'ORDER BY s.name');$s->execute();return $s->fetchAll();
    }
    public function save(?int $id,string $name,string $description,int $userId): void
    {
        if ($id) { $s=$this->db->prepare('UPDATE sports SET name=?,description=? WHERE id=?'); $s->execute([$name,$description ?: null,$id]); }
        else { $s=$this->db->prepare('INSERT INTO sports(name,description,created_by) VALUES(?,?,?)'); $s->execute([$name,$description ?: null,$userId]); }
    }
    public function setActive(int $id,int $active): void { $s=$this->db->prepare('UPDATE sports SET active=? WHERE id=?'); $s->execute([$active,$id]); }
    public function find(int $id): ?array { $s=$this->db->prepare('SELECT * FROM sports WHERE id=?');$s->execute([$id]);return $s->fetch()?:null; }
    public function hasLinkedRecords(int $id): bool { $s=$this->db->prepare('SELECT (SELECT COUNT(*) FROM activities WHERE sport_id=?)+(SELECT COUNT(*) FROM interests WHERE sport_id=?)');$s->execute([$id,$id]);return (int)$s->fetchColumn()>0; }
    public function delete(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $queries = [
                ['DELETE FROM training_group_members WHERE group_id IN (SELECT g.id FROM training_groups g JOIN activities a ON a.id=g.activity_id WHERE a.sport_id=?)', [$id]],
                ['DELETE FROM attendance WHERE enrollment_id IN (SELECT e.id FROM enrollments e JOIN activities a ON a.id=e.activity_id WHERE a.sport_id=?)', [$id]],
                ['DELETE FROM enrollments WHERE activity_id IN (SELECT id FROM activities WHERE sport_id=?)', [$id]],
                ['DELETE FROM training_groups WHERE activity_id IN (SELECT id FROM activities WHERE sport_id=?)', [$id]],
                ['DELETE FROM activities WHERE sport_id=?', [$id]],
                ['DELETE FROM interests WHERE sport_id=?', [$id]],
                ['DELETE FROM sports WHERE id=?', [$id]],
            ];
            foreach ($queries as [$sql, $params]) { $s=$this->db->prepare($sql);$s->execute($params); }
            $this->db->commit();
        } catch (\Throwable $e) { if($this->db->inTransaction())$this->db->rollBack();throw $e; }
    }
}
