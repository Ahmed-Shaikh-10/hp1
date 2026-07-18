<?php
include("hlock.php");
?>
<html>
<style>
/*==========================
    HOME PAGE CSS
===========================*/

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:
linear-gradient(rgba(7,18,35,.80),rgba(7,18,35,.85)),
url("hpw.jpg") no-repeat center center fixed;
background-size:cover;
min-height:100vh;
text-align:center;
color:white;
overflow-x:hidden;
}

/* Floating Glow */

body::before{
content:"";
position:fixed;
width:100%;
height:100%;
background:
radial-gradient(circle,#00e5ff22 2px,transparent 2px);
background-size:80px 80px;
animation:move 25s linear infinite;
z-index:-1;
}

@keyframes move{
0%{transform:translateY(0);}
100%{transform:translateY(-80px);}
}

/* Logo */

img{
width:220px;
height:auto;
margin-top:35px;
border-radius:25px;
box-shadow:0 15px 45px rgba(0,0,0,.45);
transition:.5s;
}

img:hover{
transform:scale(1.05);
}

/* Welcome Heading */

h1{
margin-top:25px;
font-size:38px;
font-weight:700;
letter-spacing:2px;
text-shadow:0 0 15px cyan;
animation:fadeDown 1s;
}

@keyframes fadeDown{

from{
opacity:0;
transform:translateY(-40px);
}

to{
opacity:1;
transform:translateY(0);
}

}

/* Dashboard Box */

center{

width:90%;
max-width:900px;
margin:40px auto;

background:rgba(255,255,255,.08);

backdrop-filter:blur(20px);

border:1px solid rgba(255,255,255,.15);

border-radius:25px;

padding:40px;

box-shadow:
0 15px 50px rgba(0,0,0,.45);

}

/* Buttons */

button{

width:280px;

padding:15px;

margin:15px;

border:none;

border-radius:50px;

cursor:pointer;

background:linear-gradient(135deg,#00c6ff,#0072ff);

font-size:17px;

font-weight:600;

transition:.4s;

box-shadow:0 12px 30px rgba(0,114,255,.35);

}

button:hover{

transform:translateY(-5px);

box-shadow:0 18px 40px rgba(0,255,255,.45);

}

button a{

color:white;

text-decoration:none;

display:block;

}

/* Welcome Text */

h2,h3,p{

margin-top:15px;

color:#f5f5f5;

}

/* Dashboard Cards */

.card{

display:inline-block;

width:180px;

padding:20px;

margin:15px;

background:rgba(255,255,255,.08);

border-radius:18px;

backdrop-filter:blur(10px);

transition:.4s;

}

.card:hover{

transform:translateY(-8px);

background:rgba(255,255,255,.15);

}

/* Divider */

hr{

border:none;

height:2px;

margin:30px auto;

background:linear-gradient(to right,transparent,cyan,transparent);

width:80%;

}

/* Footer */

footer{

margin-top:40px;

color:#ddd;

font-size:14px;

}

/* Responsive */

@media(max-width:768px){

button{

width:100%;

}

img{

width:170px;

}

h1{

font-size:28px;

}

center{

width:95%;

padding:20px;

}

}
</style>
<head>
</head>
<title><?php
echo "Welcome ".$data=$row['s_name' OR 's_cont' OR 's_mail'];
?></title>
<body><center>
<img src="hpl.jpg" width="25%" height="30%">
    <style>
        body {
            background-image: url('hpw.jpg'); 
            
            background-repeat: no-repeat; 
            
            background-size: cover; 
            
            background-position: center; 
            
            background-attachment: fixed; 
        }
    </style>
<h1> Hii Welcome To Home Page<h1><?php
echo " ".$data=$row['s_name' OR 's_cont' OR 's_mail']." You Can Add Pateints";
?>
<button><a href="hform.php">Pateint Add</a></button></br>
<?php
echo " ".$data=$row['s_name' OR 's_cont' OR 's_mail']." Also Update Pateints"
?>
<button><a href="hforgot.php">update.Pateint</a></button></br>
<?php
echo "And Search Pateints Here...!!!"
?>
<button><a href="hsearch.php">Pateint.search</a></button></br>
<button><a href="hlogout.php">logout</a></button>
</center>
</body>
</html>
