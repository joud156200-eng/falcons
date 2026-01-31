<?php
require "config.php";
function api($url){
 $ch=curl_init($url);
 curl_setopt_array($ch,[
  CURLOPT_RETURNTRANSFER=>true,
  CURLOPT_HTTPHEADER=>["Authorization: Bearer ".FACEIT_API_KEY]
 ]);
 $r=curl_exec($ch);
 curl_close($ch);
 return json_decode($r,true);
}
function upcoming($game=null){
 $url="https://open.faceit.com/data/v4/teams/".TEAM_ID."/matches?type=upcoming";
 $d=api($url);
 if(!$game) return $d;
 $d['items']=array_filter($d['items'],fn($m)=>$m['game']==$game);
 return $d;
}
function results($game=null){
 $url="https://open.faceit.com/data/v4/teams/".TEAM_ID."/matches?type=past";
 $d=api($url);
 if(!$game) return $d;
 $d['items']=array_filter($d['items'],fn($m)=>$m['game']==$game);
 return $d;
}
?>