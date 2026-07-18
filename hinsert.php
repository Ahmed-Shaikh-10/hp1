<?php
include("hconfig.php");
if(($_SERVER['REQUEST_METHOD'] == 'POST'))
{
  $a = $_POST['name'];
  $b = $_POST['add'];
  $c = $_POST['cont'];
  $d = $_POST['email'];
  $e = $_POST['des'];
  $f = $_POST['age'];  
  $g = $_POST['reg'];
  $h = $_POST['doc'];
  $i = $_POST['adm'];
  $j = $_POST['dis'];
  $k = $_POST['bg'];
  $l = $_POST['gen'];
  $m = $_POST['fl'];
  $n = $_POST['rn'];
  $o = $_POST['bill'];
  $qry = mysql_query("INSERT INTO a_hp.patient(p_name,p_add,p_cont,p_email,p_desease,p_age,p_regi,p_doc,p_admit,p_discarge,p_bg,p_gen,p_floor,p_room,p_bill) 
  VALUES('$a','$b','$c','$d','$e','$f','$g','$h','$i','$j','$k','$l','$m','$n','$o')");

	if ($qry == true)
	{
	echo "<center>"."INSERT HOGYA FHIR RETURN JA KE CHECK KAR DATABASE ME"."</center>";
	}
	else
	{
	echo "not".mysql_error();
	}

}
else
	{
	echo "Request method is not POST";
	}
?>
<html>
<body  background=".jpg"  style="color:black;"><center>
<button><a href="hform.php">back.to.add</a></button>
</body></center>
</html>