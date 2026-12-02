<?php
declare(strict_types=1);

use App\Controllers\{AuthController,PortalController};
use App\Core\Security;

require dirname(__DIR__).'/app/Core/Database.php';
spl_autoload_register(function(string $class): void {
    $root=dirname(__DIR__).'/';
    if(str_starts_with($class,'App\\Controllers\\'))$file=$root.'controllers/'.str_replace('\\','/',substr($class,strlen('App\\Controllers\\'))).'.php';
    elseif(str_starts_with($class,'App\\Models\\'))$file=$root.'models/'.str_replace('\\','/',substr($class,strlen('App\\Models\\'))).'.php';
    elseif(str_starts_with($class,'App\\Core\\'))$file=$root.'app/Core/'.str_replace('\\','/',substr($class,strlen('App\\Core\\'))).'.php';
    else return;
    if(is_file($file))require $file;
});
class_alias(App\Core\Security::class, 'Security');
$config=require dirname(__DIR__).'/config/config.php';
$sessionPath=dirname(__DIR__).'/storage/sessions';
if(!is_dir($sessionPath))mkdir($sessionPath,0770,true);
session_save_path($sessionPath);session_name($config['session_name']);session_start();
header('X-Content-Type-Options: nosniff');header('X-Frame-Options: DENY');header('Referrer-Policy: same-origin');
$auth=new AuthController();$app=new PortalController();$route=$_GET['r']??(isset($_SESSION['user'])?'dashboard':'login');
try {
    switch($route){
        case 'login':$auth->login();break; case 'register':$auth->register();break;case 'logout':$auth->logout();break;
        case 'dashboard':$app->dashboard();break;case 'sports':$app->sports();break;case 'activities':$app->activities();break;
        case 'enroll':$app->enroll();break;case 'participation':$app->participation();break;case 'students':$app->students();break;
        case 'users':$app->users();break;case 'interests':$app->interests();break;case 'groups':$app->groups();break;case 'group-member':$app->addMember();break;
        default:http_response_code(404);echo 'Página não encontrada.';
    }
} catch(Throwable $e){ error_log((string)$e);http_response_code(500);echo 'Ocorreu um erro inesperado. Tente novamente ou contate a equipe responsável.'; }
