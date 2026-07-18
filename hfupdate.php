<?php
include("hconfig.php");
if($_SERVER['REQUEST_METHOD'] == 'POST')
{
$p_name= $_POST['name'];
$p_dis=  $_POST['dis'];
$p_bill= $_POST['bill'];
$qry = mysql_query("UPDATE a_hp.patient SET p_discarge ='$p_dis' AND p_bill='$p_bill' WHERE
 patient.p_name ='$p_name' OR p_id='$p_name' ");

if($qry == true)
  {
echo "<center><h1><big><tt>updated changes</center></h1></big></tt>";
  }
else
  {
echo "not".mysql_error();
  }
}
else
{
echo "not post";
}

?>
