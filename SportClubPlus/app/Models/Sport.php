<?php
declare(strict_types=1);
namespace App\Models;

final class Sport extends Model
{
    public function all(bool $activeOnly=false): array
    {
        return $this->db->query('SELECT s.*,u.name creator,(SELECT COUNT(*) FROM activities a WHERE a.sport_id=s.id) activity_count FROM sports s JOIN users u ON u.id=s.created_by '.($activeOnly?'WHERE s.active=1 ':'').'ORDER BY s.name')->fetchAll();
    }
    public function save(?int $id,string $name,string $description,int $userId): void
    {
        if ($id) { $s=$this->db->prepare('UPDATE sports SET name=?,description=? WHERE id=?'); $s->execute([$name,$description ?: null,$id]); }
        else { $s=$this->db->prepare('INSERT INTO sports(name,description,created_by) VALUES(?,?,?)'); $s->execute([$name,$description ?: null,$userId]); }
    }
    public function setActive(int $id,int $active): void { $s=$this->db->prepare('UPDATE sports SET active=? WHERE id=?'); $s->execute([$active,$id]); }
    public function find(int $id): ?array { $s=$this->db->prepare('SELECT * FROM sports WHERE id=?');$s->execute([$id]);return $s->fetch()?:null; }
    public function hasActivities(int $id): bool { $s=$this->db->prepare('SELECT COUNT(*) FROM activities WHERE sport_id=?');$s->execute([$id]);return (int)$s->fetchColumn()>0; }
    public function delete(int $id): void { $s=$this->db->prepare('DELETE FROM sports WHERE id=?');$s->execute([$id]); }
}
