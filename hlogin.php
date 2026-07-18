<?php
session_start();

include("hconfig.php");
if(isset($_SESSION['login_user']))
{
	header("location:hhome.php");
}
  if($_SERVER['REQUEST_METHOD'] == "POST")
{
	$myusername=$_POST ['username'];
	$mypassword=$_POST ['password'];
	$password=md5($mypassword);
	$sql="SELECT s_id FROM staff WHERE s_name='$myusername' OR s_mail='$myusername' 
	OR s_cont='$myusername'
	AND s_pass='$password'";
	$result=mysql_query($sql);
	$row=mysql_fetch_array($result);
	
	
	$count=mysql_num_rows($result);


	if($count==1)
		
	
	{
		$_SESSION['login_user']=$myusername;
		header("location:hhome.php");
	}
	else
	{
		echo "your login name or password is invalid";
}
}
?>

<html>
<head>
<style>
/* ==============================
   HOSPITAL MANAGEMENT UI
   ============================== */

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:
linear-gradient(rgba(10,25,47,.72),rgba(8,20,38,.82)),
url("hp.jpg") center center/cover no-repeat fixed;
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:40px;
overflow-x:hidden;
}

/* Floating background */

body::before{
content:"";
position:fixed;
top:-20%;
left:-20%;
width:140%;
height:140%;
background:
radial-gradient(circle at 20% 20%,rgba(0,255,255,.10),transparent 25%),
radial-gradient(circle at 80% 30%,rgba(0,128,255,.12),transparent 30%),
radial-gradient(circle at 50% 80%,rgba(0,255,150,.08),transparent 25%);
animation:moveBg 18s linear infinite;
pointer-events:none;
z-index:-2;
}

@keyframes moveBg{
0%{transform:rotate(0deg) scale(1);}
50%{transform:rotate(180deg) scale(1.08);}
100%{transform:rotate(360deg) scale(1);}
}

/* Glass Card */

form{
width:100%;
max-width:650px;
padding:45px;
border-radius:25px;
background:rgba(255,255,255,.10);
backdrop-filter:blur(18px);
-webkit-backdrop-filter:blur(18px);
border:1px solid rgba(255,255,255,.25);
box-shadow:
0 20px 60px rgba(0,0,0,.45),
0 0 40px rgba(0,170,255,.20);
animation:fadeUp .8s ease;
}

@keyframes fadeUp{
from{
opacity:0;
transform:translateY(40px);
}
to{
opacity:1;
transform:translateY(0);
}
}

h1,h2,h3{
color:#fff;
text-align:center;
margin-bottom:18px;
font-weight:700;
letter-spacing:1px;
}

p{
color:#f1f1f1;
text-align:center;
margin-bottom:20px;
}

/* Inputs */

input,
select,
textarea{
width:100%;
padding:15px 18px;
margin:10px 0;
border:none;
outline:none;
border-radius:14px;
background:rgba(255,255,255,.16);
color:#fff;
font-size:15px;
transition:.35s;
border:1px solid rgba(255,255,255,.18);
}

input::placeholder,
textarea::placeholder{
color:#ddd;
}

input:focus,
textarea:focus,
select:focus{
background:rgba(255,255,255,.22);
border:1px solid #00d4ff;
box-shadow:
0 0 12px rgba(0,212,255,.55);
transform:scale(1.02);
}

/* Radio */

input[type=radio]{
width:auto;
margin-right:6px;
transform:scale(1.2);
}

/* Buttons */

button,
input[type=submit],
input[type=reset]{
padding:14px 35px;
border:none;
border-radius:40px;
cursor:pointer;
font-size:16px;
font-weight:600;
margin:12px 6px;
color:#fff;
background:linear-gradient(135deg,#00c6ff,#0072ff);
box-shadow:0 10px 25px rgba(0,114,255,.35);
transition:.35s;
}

button:hover,
input[type=submit]:hover,
input[type=reset]:hover{
transform:translateY(-4px) scale(1.03);
box-shadow:0 18px 40px rgba(0,170,255,.45);
}

button:active,
input[type=submit]:active{
transform:scale(.96);
}

/* Links */

a{
text-decoration:none;
color:white;
font-weight:600;
}

a:hover{
color:#00e5ff;
}

/* Tables */

table{
width:100%;
border-collapse:collapse;
margin-top:25px;
background:rgba(255,255,255,.08);
border-radius:18px;
overflow:hidden;
}

th{
background:#008cff;
color:white;
padding:16px;
}

td{
padding:14px;
text-align:center;
color:white;
border-bottom:1px solid rgba(255,255,255,.12);
}

tr:hover{
background:rgba(255,255,255,.08);
}

/* Search Box */

input[type=text]{
transition:.35s;
}

input[type=text]:hover{
box-shadow:0 0 15px rgba(0,255,255,.35);
}

/* Scrollbar */

::-webkit-scrollbar{
width:10px;
}

::-webkit-scrollbar-track{
background:#071321;
}

::-webkit-scrollbar-thumb{
background:#00bfff;
border-radius:20px;
}

/* Images */

img{
max-width:100%;
border-radius:18px;
box-shadow:0 10px 35px rgba(0,0,0,.35);
transition:.4s;
}

img:hover{
transform:scale(1.04);
}

/* Footer */

footer{
margin-top:25px;
text-align:center;
color:#ddd;
font-size:14px;
}

/* Responsive */

@media(max-width:768px){

body{
padding:20px;
}

form{
padding:25px;
}

button,
input[type=submit],
input[type=reset]{
width:100%;
margin-top:12px;
}

h1{
font-size:28px;
}

}
</style>

</head>

<body background="hp.jpg">
<form action="" method="POST">
<center>

<input type="text" id="username" name="username"
value="" placeholder="Enter Username or Email or Contact">

<input type="password" id="password" name="password"
value="" placeholder="Enter Password">

<input type="submit" value="log in" >
</form><br>

<button><a class="" href="hforgot.php">
Forgot Password</a></button>

</center>
</body>
</html>