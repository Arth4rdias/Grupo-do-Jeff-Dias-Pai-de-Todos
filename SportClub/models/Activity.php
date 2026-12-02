<?php
declare(strict_types=1);
namespace App\Models;

final class Activity extends Model
{
    public function all(array $user, string $search=''): array
    {
        $sql='SELECT a.*,s.name sport_name,u.name teacher_name,(SELECT COUNT(*) FROM enrollments e WHERE e.activity_id=a.id AND e.status="enrolled") enrolled,(SELECT COUNT(*) FROM enrollments e2 WHERE e2.activity_id=a.id) total_enrollments,(SELECT COUNT(*) FROM training_groups g WHERE g.activity_id=a.id) group_count FROM activities a JOIN sports s ON s.id=a.sport_id JOIN users u ON u.id=a.teacher_id';
        $where=[];$params=[];
        if ($user['role']==='student') {$where[]='a.status="open"';$where[]='a.activity_date>=CURDATE()';}
        elseif ($user['role']==='teacher') {$where[]='a.teacher_id=?';$params[]=(int)$user['id'];}
        if(trim($search)!==''){$where[]='(a.title LIKE ? OR s.name LIKE ? OR a.location LIKE ?)';$term='%'.trim($search).'%';array_push($params,$term,$term,$term);}
        if($where)$sql.=' WHERE '.implode(' AND ',$where);
        $sql.=' ORDER BY a.activity_date DESC,a.start_time';$s=$this->db->prepare($sql);$s->execute($params);return $s->fetchAll();
    }
    public function save(?int $id,array $d,int $actor): void
    {
        if($id){$s=$this->db->prepare('UPDATE activities SET sport_id=?,teacher_id=?,title=?,details=?,activity_date=?,start_time=?,end_time=?,location=?,capacity=?,status=? WHERE id=?');$s->execute([$d['sport_id'],$d['teacher_id'],$d['title'],$d['details']?:null,$d['activity_date'],$d['start_time'],$d['end_time'],$d['location'],$d['capacity'],$d['status'],$id]);}
        else{$s=$this->db->prepare('INSERT INTO activities(sport_id,teacher_id,title,details,activity_date,start_time,end_time,location,capacity) VALUES(?,?,?,?,?,?,?,?,?)');$s->execute([$d['sport_id'],$d['teacher_id']?:$actor,$d['title'],$d['details']?:null,$d['activity_date'],$d['start_time'],$d['end_time'],$d['location'],$d['capacity']]);}
    }
    public function find(int $id): ?array { $s=$this->db->prepare('SELECT * FROM activities WHERE id=?');$s->execute([$id]);return $s->fetch()?:null; }
    public function delete(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $queries = [
                ['DELETE FROM training_group_members WHERE group_id IN (SELECT id FROM training_groups WHERE activity_id=?)', [$id]],
                ['DELETE FROM attendance WHERE enrollment_id IN (SELECT id FROM enrollments WHERE activity_id=?)', [$id]],
                ['DELETE FROM enrollments WHERE activity_id=?', [$id]],
                ['DELETE FROM training_groups WHERE activity_id=?', [$id]],
                ['DELETE FROM activities WHERE id=?', [$id]],
            ];
            foreach ($queries as [$sql, $params]) { $s=$this->db->prepare($sql);$s->execute($params); }
            $this->db->commit();
        } catch (\Throwable $e) { if($this->db->inTransaction())$this->db->rollBack();throw $e; }
    }
    public function hasLinkedRecords(int $id): bool { $s=$this->db->prepare('SELECT (SELECT COUNT(*) FROM enrollments WHERE activity_id=?)+(SELECT COUNT(*) FROM training_groups WHERE activity_id=?)');$s->execute([$id,$id]);return (int)$s->fetchColumn()>0; }
    public function cancel(int $id): void { $s=$this->db->prepare('UPDATE activities SET status="cancelled" WHERE id=?');$s->execute([$id]); }
    public function capacityAvailable(int $id): bool { $s=$this->db->prepare('SELECT a.capacity,a.status,a.activity_date,(SELECT COUNT(*) FROM enrollments e WHERE e.activity_id=a.id AND e.status="enrolled") total FROM activities a WHERE a.id=?');$s->execute([$id]);$a=$s->fetch();return $a && $a['status']==='open' && $a['activity_date']>=date('Y-m-d') && (int)$a['total']<(int)$a['capacity']; }
}
