<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Security;
use App\Core\View;
use App\Models\User;

final class AuthController
{
    public function login(): void
    {
        if($_SERVER['REQUEST_METHOD']==='POST'){
            Security::verifyCsrf();$user=(new User())->findByEmail(strtolower(trim($_POST['email']??'')));
            if($user && password_verify((string)($_POST['password']??''),$user['password_hash'])){
                session_regenerate_id(true);unset($user['password_hash']);$_SESSION['user']=$user;header('Location: ?r=dashboard');exit;
            }
            $_SESSION['flash']=['type'=>'error','text'=>'E-mail ou senha inválidos.'];header('Location: ?r=login');exit;
        }
        View::render('auth/login',['title'=>'Entrar']);
    }
    public function register(): void
    {
        $model=new User();$first=$model->count()===0;
        if($_SERVER['REQUEST_METHOD']==='POST'){
            Security::verifyCsrf();$name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$password=(string)($_POST['password']??'');$class=trim($_POST['class_name']??'');
            if(mb_strlen($name)<2 || mb_strlen($name)>120 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>190 || strlen($password)<8 || mb_strlen($class)>60){$_SESSION['flash']=['type'=>'error','text'=>'Confira nome, e-mail, turma e use uma senha com pelo menos 8 caracteres.'];header('Location: ?r=register');exit;}
            try{$model->create($name,$email,$password,$first?'admin':'student',$class);$_SESSION['flash']=['type'=>'success','text'=>$first?'Conta administradora criada. Faça login.':'Cadastro realizado. Faça login.'];}
            catch(\PDOException $e){$_SESSION['flash']=['type'=>'error','text'=>'Não foi possível concluir o cadastro. Verifique se o e-mail já está em uso.'];}
            header('Location: ?r=login');exit;
        }
        View::render('auth/register',['title'=>'Criar conta','first'=>$first]);
    }
    public function logout(): void { Security::verifyCsrf();$_SESSION=[];session_regenerate_id(true);header('Location: ?r=login');exit; }
}
