<!DOCTYPE HTML>
<html>
<head><style>
/*=========================
 ADD PATIENT FORM CSS
==========================*/

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:
linear-gradient(rgba(8,20,45,.82),rgba(8,20,45,.88)),
url("hp.jpg") center/cover fixed no-repeat;
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:40px;
}

form{

width:900px;
max-width:100%;

background:rgba(255,255,255,.10);

backdrop-filter:blur(18px);

border-radius:25px;

padding:40px;

box-shadow:
0 20px 60px rgba(0,0,0,.5);

border:1px solid rgba(255,255,255,.2);

animation:popup .8s;

}

@keyframes popup{

from{

opacity:0;
transform:translateY(50px);

}

to{

opacity:1;
transform:translateY(0);

}

}

h1{

color:#fff;

text-align:center;

font-size:34px;

margin-bottom:15px;

}

p{

text-align:center;

color:#ddd;

margin-bottom:25px;

}

input[type=text],
input[type=email],
input[type=date],
input[type=number],
select{

width:100%;

padding:15px;

margin:10px 0;

border:none;

outline:none;

border-radius:12px;

background:rgba(255,255,255,.12);

color:white;

font-size:15px;

transition:.3s;

border:1px solid rgba(255,255,255,.15);

}

input::placeholder{

color:#ddd;

}

input:focus{

border:1px solid #00e5ff;

background:rgba(255,255,255,.20);

box-shadow:0 0 15px rgba(0,229,255,.4);

}

input[type=radio]{

margin:10px;

transform:scale(1.2);

}

button,
input[type=submit],
input[type=reset]{

padding:14px 40px;

margin:15px 8px;

border:none;

border-radius:40px;

background:linear-gradient(135deg,#00c6ff,#0072ff);

color:white;

font-size:16px;

font-weight:600;

cursor:pointer;

transition:.4s;

box-shadow:0 10px 25px rgba(0,114,255,.35);

}

button:hover,
input[type=submit]:hover,
input[type=reset]:hover{

transform:translateY(-5px);

box-shadow:0 15px 35px rgba(0,212,255,.45);

}

a{

color:white;

text-decoration:none;

}

hr{

border:none;

height:2px;

background:linear-gradient(to right,transparent,#00e5ff,transparent);

margin:20px 0;

}

::-webkit-scrollbar{

width:10px;

}

::-webkit-scrollbar-thumb{

background:#00bfff;

border-radius:20px;

}

@media(max-width:768px){

form{

padding:20px;

}

button,
input[type=submit],
input[type=reset]{

width:100%;

margin-top:10px;

}

h1{

font-size:28px;

}

}
</style></head>
<title>Pateint Add </title>
</head>
<body background="hp.jpg">    <style>
        body {
            /* Set the path to your image file or online URL */
            background-image: url('hp.jpg'); 
            
            /* Prevents the image from repeating like a grid */
            background-repeat: no-repeat; 
            
            /* Forces the image to stretch and cover the entire screen */
            background-size: cover; 
            
            /* Centers the image horizontally and vertically */
            background-position: center; 
            
            /* Keeps the background fixed in place while scrolling */
            background-attachment: fixed; 
        }
    </style>
<center style="color:black;">
<form id="reg" action="hinsert.php" method="POST">
<?php
include("hlock.php");//direct nahi khulega hform.php dalnese
?>

<h1><i>Enter Pateints Details !!!</i></h1>

<p><i>ENTER YOUR PERSONAL DETAILS BELOW<i/><p/>
<input type="text" name="name" id="name"
value="" placeholder="Enter Name" ></br>

<input type="text" name="add" id="name"
value="" placeholder="Enter Address" ></br>
  
<input type="text" name="cont" id="name"
value="" placeholder="Enter Contact" ></br>

<input type="text" name="email" id="name"
value="" placeholder="Enter eMail" ></br>

<input type="text" name="des" id="name"
value="" placeholder="Enter Deaseas" ></br>

<input type="text" name="age" id="name"
value="" placeholder="Enter Age" ></br>

<input type="text" name="reg" id="name"
value="" placeholder="Enter Registerd no "></br>

<input type="text" name="doc" id=""
value="" placeholder="Doctor Name " ></br>

<input type="text" name="adm" id="name"
value="" placeholder="Enter Addmit" ></br>

<input type="text" name="dis" id="name"
value="" placeholder="Enter Discharge" ></br>

<input type="text" name="bg" id="name"
value="" placeholder="Enter Blood Group" ></br>

<input type="radio" name="gen" value="Male">Male
<input type="radio" name="gen" value="Female">Female
<input type="radio" name="gen" value="Other">Other<br/>

<input type="text" name="fl" id="name"
value="" placeholder="Enter Floor " ></br>

<input type="text" name="rn" id="name"
value="" placeholder="Enter Room no " ></br>

<input type="text" name="bill" id="name"
value="" placeholder="Enter Amount " ></br>



  <button type="submit">SUBMIT</button>

  
  <input type="reset" name="reset" value="refresh"></br>
    <button><a href="hhome.php">back.to.home.page</a></button>

  
</form></center>
</body>
</html>


