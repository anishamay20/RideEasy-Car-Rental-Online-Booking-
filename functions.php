<?php
function e($str){ return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

function money($n){ return CURRENCY . number_format((float)$n, 2); }

function calcDays($pickup, $ret){
  $d1 = new DateTime($pickup);
  $d2 = new DateTime($ret);
  $diff = $d1->diff($d2)->days;
  return max(1, $diff);
}

function genRefCode(){
  return 'RE-' . strtoupper(bin2hex(random_bytes(4)));
}

function flash($key, $msg=null){
  if ($msg !== null) { $_SESSION['flash'][$key] = $msg; return; }
  if (!empty($_SESSION['flash'][$key])) {
    $m = $_SESSION['flash'][$key]; unset($_SESSION['flash'][$key]); return $m;
  }
  return null;
}