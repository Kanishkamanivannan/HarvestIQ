<?php

 $HOSTNAME='localhost'; // name used to identify a sy I

 $USERNAME='root'; //default name

$PASSWORD='';

 $DATABASE='backend';

 $con=mysqli_connect($HOSTNAME, $USERNAME, $PASSWORD, $DATABASE);

if($con){

 echo "Connection successful";



}



else{



die(mysqli_error($con));



}


?>