<html>
<body style="color:black;">
<form action="" method="POST">
<center>search here patients
<input type="text" name="searchname">
<input type="submit" value="SEARCH" name="search">
</center>
</form>
</body>
</html>
<?php


   require_once("hconfig.php");
   if($_SERVER["REQUEST_METHOD"] == "POST")
   {
      $search = $_POST["searchname"];
	  $qry = mysql_query("SELECT * FROM patient WHERE p_name
	  LIKE '%$search%' OR p_cont LIKE '%$search%' OR p_email LIKE '%$search%'");
	  while ($row = mysql_fetch_array($qry))
	  {
	     echo$row["p_id"]."<br/>";
		 echo$row["p_regi"]."<br/>";
		 echo$row["p_name"]."<br/>";
		 echo$row["p_cont"]."<br/>";
		 echo$row["p_email"]."<br/><br>";
		}
	}
	
	?>