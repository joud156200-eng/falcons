<?php
require "faceit.php";
if(!isset($_SESSION['login'])){
 echo '<form method="post" action="auth.php">
 <h2>تسجيل الدخول</h2>
 <input name="user" placeholder="user"><br>
 <input name="pass" type="password" placeholder="pass"><br>
 <button>دخول</button>
 </form>';
 exit;
}
$game=$_GET['game']??null;
$up=upcoming($game);
$res=results($game);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>Falcons FACEIT</title>
<link rel="stylesheet" href="style.css">
<script src="notify.js"></script>
</head>
<body>
<img src="falcons.png" width="120">
<a href="logout.php">خروج</a>

<h3>فلترة</h3>
<a href="?">الكل</a> |
<a href="?game=cs2">COD</a> |
<a href="?game=rocket_league">RL</a>

<h2>القادمة</h2>
<?php foreach($up['items']??[] as $m){ ?>
<div class="card">
<?=$m['competition_name']?> - <?=$m['game']?>
</div>
<?php } ?>

<h2>النتائج</h2>
<?php foreach($res['items']??[] as $m){ ?>
<div class="card">
<?=$m['competition_name']?> - <?=$m['status']?>
</div>
<?php } ?>
</body>
</html>