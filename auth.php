<?php require_once __DIR__.'/functions.php';
function admin(){if(empty($_SESSION['admin']))redirect('admin/login.php');$a=q('SELECT * FROM admins WHERE id=?',[$_SESSION['admin']])->fetch();if(!$a){session_destroy();redirect('admin/login.php');}if($a['must_change']&&basename($_SERVER['SCRIPT_NAME'])!=='password.php'&&basename($_SERVER['SCRIPT_NAME'])!=='logout.php')redirect('admin/password.php');return $a;}
function adminhead($title){
    $logged=!empty($_SESSION['admin']);
    $cur=basename($_SERVER['SCRIPT_NAME'],'.php'); if($cur==='edit-post')$cur='posts';
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>'.e($title).' · Admin</title><link rel="stylesheet" href="'.e(url('assets/css/admin.css')).'"></head><body class="'.($logged?'adm':'adm-login').'">';
    if(!$logged){echo '<main class="login-wrap"><div class="login-brand"><span class="mark">✈</span><h1>Airlines Group Travel</h1><p>Administrator sign in</p></div>';return;}
    $who=q('SELECT username FROM admins WHERE id=?',[$_SESSION['admin']])->fetchColumn();
    $nav=['dashboard'=>['Dashboard','▦'],'posts'=>['Blog posts','✎'],'add-post'=>['New post','＋'],'categories'=>['Categories','☰'],'media'=>['Media','▣'],'pages'=>['Pages','❏'],'messages'=>['Enquiries','✉'],'settings'=>['Settings','⚙'],'password'=>['Password','🔑']];
    echo '<aside class="side"><a class="brand" href="'.e(url('admin/dashboard.php')).'"><span class="mark">✈</span> Admin panel</a><nav>';
    foreach($nav as $p=>[$n,$i])echo '<a href="'.e(url('admin/'.$p.'.php')).'"'.($cur===$p?' class="on" aria-current="page"':'').'><i>'.$i.'</i>'.e($n).'</a>';
    echo '</nav><div class="side-foot"><a target="_blank" rel="noopener" href="'.e(url()).'">View website ↗</a><a target="_blank" rel="noopener" href="'.e(url('blog/')).'">View blog ↗</a><div class="who">Signed in as <b>'.e($who).'</b></div><form method="post" action="'.e(url('admin/logout.php')).'">'.token().'<button>Log out</button></form></div></aside><main class="main"><header class="page-head"><h1>'.e($title).'</h1></header><div class="content">';
}
function adminfoot(){echo (!empty($_SESSION['admin'])?'</div></main>':'</main>').'<script src="'.e(url('assets/js/editor.js')).'"></script></body></html>';}
function field($name,$label,$value='',$type='text'){echo '<label>'.e($label).'<input type="'.e($type).'" name="'.e($name).'" value="'.e($value).'"></label>';}
function editor($value){echo '<label>Content</label><div class="toolbar">';foreach(['bold'=>'Bold','italic'=>'Italic','insertUnorderedList'=>'Bullets','insertOrderedList'=>'Numbers','h2'=>'Heading 2','h3'=>'Heading 3','createLink'=>'Link'] as $k=>$v)echo '<button type="button" data-cmd="'.$k.'">'.$v.'</button>';echo '</div><div class="editor" contenteditable="true" role="textbox" aria-label="Rich text content">'.clean($value).'</div><textarea name="content" class="editor-source" aria-label="HTML content">'.e($value).'</textarea>';}
