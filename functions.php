<?php
$config=require __DIR__.'/../config/config.php'; require __DIR__.'/../config/database.php';
ini_set('display_errors','0'); ini_set('log_errors','1'); date_default_timezone_set('UTC');
if (!headers_sent()) { header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: strict-origin-when-cross-origin'); header('X-Frame-Options: SAMEORIGIN'); }
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','samesite'=>'Lax']); ini_set('session.use_strict_mode','1'); session_start();
function e($s): string {return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function url($p=''): string {global $config; $base=rtrim($config['base_url'],'/'); if(!$base){$root=str_replace('\\','/',realpath(__DIR__.'/..'));$doc=str_replace('\\','/',realpath($_SERVER['DOCUMENT_ROOT']??$root)?:$root);$base=str_starts_with($root,$doc)?substr($root,strlen($doc)):'';} return $base.'/'.ltrim($p,'/');}
function absolute($p=''): string { $u=url($p); return preg_match('~^https?://~',$u)?$u:''; }
function q($sql,$args=[]){$s=db()->prepare(sql_compat($sql));$s->execute($args);return $s;}
function settings(){static $s;return $s??=q('SELECT name,value FROM site_settings')->fetchAll(PDO::FETCH_KEY_PAIR);}
function csrf(){return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function token(){return '<input type="hidden" name="csrf" value="'.e(csrf()).'">';}
function check(){if(!hash_equals(csrf(),(string)($_POST['csrf']??''))){http_response_code(403);exit('Invalid request token.');}}
function redirect($p){header('Location: '.url($p));exit;}
function posturl($slug){global $config;return url($config['pretty_urls']?'blog/'.rawurlencode($slug).'/':'blog/post.php?slug='.rawurlencode($slug));}
function visible(){return "status IN ('published','scheduled') AND published_at <= '".gmdate('Y-m-d H:i:s')."'";}
function slug($s){return trim(preg_replace('/[^a-z0-9]+/','-',strtolower($s)),'-');}
// Deliberately strict HTML subset: remove all attributes except safe link targets.
function clean($html){$html=preg_replace('~<(script|style|iframe|object)\b[^>]*>.*?</\1\s*>~is','',$html);$allowed=['p','h2','h3','h4','ul','ol','li','strong','em','b','i','br','blockquote','a'];$parts=preg_split('~(<[^>]*>)~s',$html,-1,PREG_SPLIT_DELIM_CAPTURE);$out='';foreach($parts as $part){if(!str_starts_with($part,'<')){$out.=e(html_entity_decode($part,ENT_QUOTES|ENT_HTML5,'UTF-8'));continue;}if(!preg_match('~^<(/?)([a-z0-9]+)\b([^>]*)>$~is',$part,$m))continue;$tag=strtolower($m[2]);if(!in_array($tag,$allowed,true))continue;if($m[1]){$out.='</'.$tag.'>';continue;}if($tag==='a'&&preg_match('~\bhref\s*=\s*([\x22\x27])(.*?)\1~is',$m[3],$a)){$u=html_entity_decode($a[2],ENT_QUOTES|ENT_HTML5,'UTF-8');if(preg_match('~^(https?://|/[^/\\\\]|#)~i',$u)&&!preg_match('/[\x00-\x20]/',$u)){$out.='<a href="'.e($u).'">';continue;}}$out.='<'.$tag.'>';}return $out;}

function social(){foreach(['facebook','twitter','instagram','linkedin','youtube'] as $k){$v=settings()[$k]??'';if(preg_match('~^https://~i',$v))echo '<a target="_blank" rel="noopener noreferrer" href="'.e($v).'">'.e(ucfirst($k)).'</a> ';}}
function imagepath($p){return url($p?:'assets/images/flight.svg');}
function fail($s){http_response_code(400);exit(e($s));}
set_exception_handler(function($ex){error_log((string)$ex);http_response_code(500);echo 'Website unavailable. Check configuration and server error logs.';});
