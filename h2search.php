<html>
<body style="color:black;">
<form action="" method="POST">
<center>search here doctorr name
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
	  $qry = mysql_query("SELECT * FROM patient WHERE p_doc
	  LIKE '%$search%' OR p_dis LIKE '%$search%' OR p_adm LIKE '%$search%'");
	  while ($row = mysql_fetch_array($qry))
	  {
	     echo$row["p_doc"]."<br/>";
		 echo$row["p_dis"]."<br/>";
		 echo$row["p_adm"]."<br/><br>";
		}
	}
	?>