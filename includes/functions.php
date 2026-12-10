<?php
require_once __DIR__.'/../config.php';
function user(){return $_SESSION['user']??null;}
function require_login(){if(!user())go('/a/login.php');}
function require_role($r){require_login();if(user()['role']!==$r){http_response_code(403);exit('Access denied');}}
function flash($m=null){if($m!==null){$_SESSION['flash']=$m;return;}$v=$_SESSION['flash']??'';unset($_SESSION['flash']);return $v;}
function csrf(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function check_csrf(){if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(400);exit('Invalid request');}}
function upload_cv($file,$old=null){
 if(!$file||($file['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)return $old;
 if($file['error']!==UPLOAD_ERR_OK)throw new RuntimeException('CV upload failed.');
 if($file['size']>5*1024*1024)throw new RuntimeException('CV must be 5 MB or smaller.');
 $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
 if(!in_array($ext,['pdf','doc','docx']))throw new RuntimeException('Only PDF, DOC and DOCX files are allowed.');
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
 $ok=['pdf'=>'application/pdf','doc'=>'application/msword','docx'=>'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
 if($mime!==($ok[$ext]??''))throw new RuntimeException('Invalid CV file type.');
 $dir=__DIR__.'/../uploads/cv';if(!is_dir($dir)&&!mkdir($dir,0755,true))throw new RuntimeException('Cannot create CV folder.');
 $name=bin2hex(random_bytes(18)).'.'.$ext;if(!move_uploaded_file($file['tmp_name'],$dir.'/'.$name))throw new RuntimeException('Could not save CV.');
 return $name;
}
