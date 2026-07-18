<!--<?php
//include("h1search.php");
//include("h2search.php");
?>
<html>
<body>
<center>
<button><a href="hhome.php">back.home</a></button>
</center>
</body>
</html>--!>
<html>
<body style="color:black;" background="hp.jpg">
<style><?php include("hlock.php");?>
table
{
	
	
	
}
</style>
<form action="" method="POST">
<center>search here name
<input type="text" name="searchname"><br>search here cont
<input type="text" name="searchname1"><br>
<input type="submit" value="SEARCH" name="search1">

<br>
<button><a href="hhome.php">back.to.home.page</a></button><br>	

<?php


   require_once("hconfig.php");
   if($_SERVER["REQUEST_METHOD"] == "POST")
   {
	  
      $search = $_POST["searchname"];
	  $search1 = $_POST['searchname1'];
	  
	   $qry = mysql_query("SELECT * FROM patient WHERE p_name
	  LIKE '%$search%' OR p_add LIKE '%$search%' OR p_email LIKE '%$search%' AND 
	  p_doc LIKE '%$search1%'");
	  while ($row = mysql_fetch_array($qry))
	  {
	     echo$row["p_id"]."<br/>";
		 echo$row["p_regi"]."<br/>";
		 echo$row["p_name"]."<br/>";
		 echo$row["p_cont"]."<br/>";
		 echo$row["p_email"]."<br/>";
		 echo$row["p_doc"]."<br/>";
		 echo$row["p_discarge"]."<br/>";
		 echo$row["p_admit"]."<br/>";
		 echo$row["p_floor"]."<br/>";
		 echo$row["p_room"]."<br/><br/>";
		 
		}
	  } 
   
	 
	
	?></center>
</form>
</body>
</html>