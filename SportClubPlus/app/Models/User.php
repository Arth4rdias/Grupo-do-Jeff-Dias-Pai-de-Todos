<?php
declare(strict_types=1);
namespace App\Models;

final class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        $s=$this->db->prepare('SELECT * FROM users WHERE email=? AND active=1'); $s->execute([$email]); return $s->fetch() ?: null;
    }
    public function count(): int { return (int)$this->db->query('SELECT COUNT(*) FROM users')->fetchColumn(); }
    public function create(string $name,string $email,string $password,string $role,string $class): void
    {
        $s=$this->db->prepare('INSERT INTO users(name,email,password_hash,role,class_name) VALUES(?,?,?,?,?)');
        $s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role,$class ?: null]);
    }
    public function all(): array { return $this->db->query('SELECT id,name,email,role,class_name,active,created_at FROM users ORDER BY name')->fetchAll(); }
    public function find(int $id): ?array { $s=$this->db->prepare('SELECT id,name,email,role,class_name,active FROM users WHERE id=?');$s->execute([$id]);return $s->fetch()?:null; }
    public function updateProfile(int $id,string $name,string $email,string $class): void { $s=$this->db->prepare('UPDATE users SET name=?,email=?,class_name=? WHERE id=?');$s->execute([$name,$email,$class?:null,$id]); }
    public function updateActive(int $id,int $active): void { $s=$this->db->prepare('UPDATE users SET active=? WHERE id=?'); $s->execute([$active,$id]); }
}
