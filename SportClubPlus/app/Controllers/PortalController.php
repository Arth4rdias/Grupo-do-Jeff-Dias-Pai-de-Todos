<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Security;
use App\Core\View;
use App\Models\{Activity,Collaboration,Participation,Sport,User};

final class PortalController
{
    private function post(): void { if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Método não permitido.');}Security::verifyCsrf(); }
    private function flash(string $type,string $text): never { $_SESSION['flash']=['type'=>$type,'text'=>$text];header('Location: ?r=dashboard');exit; }
    public function dashboard(): void { $u=Security::requireLogin();View::render('dashboard',['title'=>'Painel','user'=>$u,'summary'=>(new Participation())->summary(),'activities'=>(new Activity())->all($u)]); }
    public function sports(): void { $u=Security::requireRole(['admin','teacher']);$m=new Sport();
        if($_SERVER['REQUEST_METHOD']==='POST'){$this->post();if(isset($_POST['toggle'])){$id=(int)$_POST['toggle'];$sport=$m->find($id);if($sport)$m->setActive($id,$sport['active']?0:1);$this->flash('success','Status atualizado.');}if(isset($_POST['delete'])){$id=(int)$_POST['delete'];if($m->hasActivities($id))$this->flash('error','Esta modalidade possui atividades e foi preservada no histórico. Arquive-a para ocultá-la das novas atividades.');$m->delete($id);$this->flash('success','Modalidade excluída.');}$id=(int)($_POST['id']??0);$name=trim($_POST['name']??'');if(mb_strlen($name)<2||mb_strlen($name)>100)$this->flash('error','O nome da modalidade deve ter entre 2 e 100 caracteres.');$m->save($id?:null,$name,trim($_POST['description']??''),(int)$u['id']);$this->flash('success','Modalidade salva.');}
        $edit=isset($_GET['edit'])?$m->find((int)$_GET['edit']):null;View::render('sports/index',['title'=>'Modalidades','user'=>$u,'sports'=>$m->all(),'edit'=>$edit]);
    }
    public function activities(): void { $u=Security::requireLogin();$m=new Activity();$role=$u['role'];
        if($_SERVER['REQUEST_METHOD']==='POST'){
            Security::requireRole(['admin','teacher']);$this->post();$id=(int)($_POST['id']??0);$d=['sport_id'=>(int)($_POST['sport_id']??0),'teacher_id'=>(int)($_POST['teacher_id']??0),'title'=>trim($_POST['title']??''),'details'=>trim($_POST['details']??''),'activity_date'=>$_POST['activity_date']??'','start_time'=>$_POST['start_time']??'','end_time'=>$_POST['end_time']??'','location'=>trim($_POST['location']??''),'capacity'=>(int)($_POST['capacity']??0),'status'=>$_POST['status']??'open'];
            $parsedDate=\DateTime::createFromFormat('!Y-m-d',$d['activity_date']);$validStatuses=['open','closed','cancelled','completed'];if(!$d['sport_id']||mb_strlen($d['title'])<3||!$parsedDate||$parsedDate->format('Y-m-d')!==$d['activity_date']||!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/',$d['start_time'])||!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/',$d['end_time'])||$d['end_time']<=$d['start_time']||mb_strlen($d['location'])<2||$d['capacity']<1||$d['capacity']>500||!in_array($d['status'],$validStatuses,true))$this->flash('error','Revise os campos da atividade, horário e capacidade.');
            if($role==='teacher'){$d['teacher_id']=(int)$u['id'];if($id){$existing=(new Activity())->find($id);if(!$existing||(int)$existing['teacher_id']!==(int)$u['id'])$this->flash('error','Você só pode alterar atividades sob sua responsabilidade.');}}(new Activity())->save($id?:null,$d,(int)$u['id']);$this->flash('success','Atividade salva.');
        }
        if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['delete'])){Security::requireRole(['admin']);$this->post();$m->cancel((int)$_POST['delete']);$this->flash('success','Atividade cancelada; o histórico de inscrições foi preservado.');}
        $editable=in_array($role,['admin','teacher'],true);$edit=isset($_GET['edit'])?$m->find((int)$_GET['edit']):null;
        if($edit&&$role==='teacher'&&(int)$edit['teacher_id']!==(int)$u['id'])$edit=null;
        $search=trim($_GET['q']??'');View::render('activities/index',['title'=>'Atividades e treinos','user'=>$u,'activities'=>$m->all($u,$search),'search'=>$search,'sports'=>(new Sport())->all(true),'teachers'=>array_values(array_filter((new User())->all(),fn($x)=>$x['role']==='teacher')),'editable'=>$editable,'edit'=>$edit]);
    }
    public function enroll(): void { $u=Security::requireRole(['student']);$this->post();$id=(int)($_POST['activity_id']??0);$m=new Activity();if(!$m->capacityAvailable($id))$this->flash('error','A atividade não está aberta ou as vagas foram preenchidas.');(new Participation())->enroll($id,(int)$u['id']);$this->flash('success','Inscrição realizada.'); }
    public function participation(): void { $u=Security::requireLogin();$m=new Participation();
        if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['cancel'])){Security::requireRole(['student']);$this->post();$m->cancel((int)$_POST['cancel'],(int)$u['id']);$this->flash('success','Inscrição cancelada.');}
        if($_SERVER['REQUEST_METHOD']==='POST'){$this->post();Security::requireRole(['teacher','admin']);$eid=(int)($_POST['enrollment_id']??0);if(!$m->canMark($eid,(int)$u['id'])&&$u['role']!=='admin')$this->flash('error','Você só pode registrar presença nos seus treinos.');$m->attendance($eid,(int)($_POST['attended']??0),trim($_POST['note']??''),(int)$u['id']);$this->flash('success','Presença atualizada.');}
        View::render('participation/index',['title'=>'Inscrições e participação','user'=>$u,'rows'=>$m->enrollments($u)]);
    }
    public function students(): void { $u=Security::requireRole(['admin','teacher']);View::render('students/index',['title'=>'Alunos','user'=>$u,'students'=>array_values(array_filter((new User())->all(),fn($x)=>$x['role']==='student'))]); }
    public function users(): void { $u=Security::requireRole(['admin']);$m=new User();
        if($_SERVER['REQUEST_METHOD']==='POST'){$this->post();if(isset($_POST['update'])){$id=(int)$_POST['update'];$name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));if(mb_strlen($name)<2||!filter_var($email,FILTER_VALIDATE_EMAIL))$this->flash('error','Confira nome e e-mail.');try{$m->updateProfile($id,$name,$email,trim($_POST['class_name']??''));}catch(\PDOException $e){$this->flash('error','Este e-mail já está associado a outra conta.');}$this->flash('success','Cadastro atualizado.');}if(isset($_POST['toggle'])){$id=(int)$_POST['toggle'];if($id!==(int)$u['id'])$m->updateActive($id,(int)($_POST['value']??0));$this->flash('success','Acesso atualizado.');}$name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$role=$_POST['role']??'student';$pass=(string)($_POST['password']??'');if(mb_strlen($name)<2||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8||!in_array($role,['admin','teacher','student'],true))$this->flash('error','Confira os dados e use uma senha com pelo menos 8 caracteres.');try{$m->create($name,$email,$pass,$role,trim($_POST['class_name']??''));}catch(\PDOException $e){$this->flash('error','E-mail já cadastrado ou não foi possível criar a conta.');}$this->flash('success','Usuário criado.');}
        if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['toggle'])){$this->post();$id=(int)$_POST['toggle'];if($id!==(int)$u['id'])$m->updateActive($id,(int)($_POST['value']??0));$this->flash('success','Acesso atualizado.');}
        $edit=isset($_GET['edit'])?$m->find((int)$_GET['edit']):null;View::render('users/index',['title'=>'Usuários','user'=>$u,'users'=>$m->all(),'edit'=>$edit]);
    }
    public function interests(): void { $u=Security::requireLogin();$c=new Collaboration();
        if($_SERVER['REQUEST_METHOD']==='POST'){$this->post();Security::requireRole(['student']);$sport=(int)($_POST['sport_id']??0);$level=$_POST['experience']??'beginner';$selected=(new Sport())->find($sport);if(!$selected||!(int)$selected['active'])$this->flash('error','Escolha uma modalidade ativa.');if(!in_array($level,['beginner','intermediate','advanced'],true))$this->flash('error','Selecione um nível válido.');$c->saveInterest((int)$u['id'],$sport,$level,(int)isset($_POST['wants_to_help']),trim($_POST['note']??''));$this->flash('success','Interesse esportivo registrado.');}
        View::render('interests/index',['title'=>'Interesses esportivos','user'=>$u,'sports'=>(new Sport())->all(true),'interests'=>in_array($u['role'],['admin','teacher'],true)?$c->interests():[]]);
    }
    public function groups(): void { $u=Security::requireRole(['admin','teacher']);$c=new Collaboration();
        if($_SERVER['REQUEST_METHOD']==='POST'){$this->post();$activity=(int)($_POST['activity_id']??0);$name=trim($_POST['name']??'');if(!$activity||mb_strlen($name)<3)$this->flash('error','Escolha uma atividade e informe o nome do grupo.');$selected=(new Activity())->find($activity);if(!$selected||($u['role']==='teacher'&&(int)$selected['teacher_id']!==(int)$u['id']))$this->flash('error','Escolha uma atividade sob sua responsabilidade.');$c->createGroup($activity,(int)$u['id'],$name,trim($_POST['description']??''));$this->flash('success','Grupo colaborativo criado.');}
        View::render('groups/index',['title'=>'Grupos colaborativos','user'=>$u,'groups'=>$c->groups(),'activities'=>(new Activity())->all($u),'students'=>array_values(array_filter((new User())->all(),fn($x)=>$x['role']==='student'))]);
    }
    public function addMember(): void { $u=Security::requireRole(['admin','teacher']);$this->post();$student=(int)($_POST['student_id']??0);$mentor=(int)($_POST['is_mentor']??0);$group=(int)($_POST['group_id']??0);$c=new Collaboration();if(!$c->isActiveStudent($student)||($u['role']==='teacher'&&!$c->canManageGroup($group,(int)$u['id'])))$this->flash('error','Confira o estudante e a responsabilidade pelo grupo.');$c->addMember($group,$student,$mentor);$this->flash('success','Participante adicionado ao grupo.'); }
}
