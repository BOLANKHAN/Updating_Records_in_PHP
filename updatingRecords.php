<?php
//Connecting to the Database
$servername = "localhost";
$username = "root";
$password = "";
$database = "database1";

//Create a connection 
$conn = mysqli_connect($servername, $username, $password , $database);

//Die if connection was not successful
if(!$conn){
    die("Sorry we failed to connect:<br>" . mysqli_connect_error());
}
else{
    echo "connection is successfully<br>";
}

$sql = "SELECT * FROM `data1` WHERE `dest` = 'Karachi'";
$result = mysqli_query($conn, $sql);
// find the number of records returned
// echo mysqli_num_rows($result);
$num = mysqli_num_rows($result);
echo $num;
echo "<br> Record found in the database";

// //Display the rows returned by the sql query
$no = 1;
if($num>0){
     // We can fetch in a better way using the while loop
    while($row = mysqli_fetch_assoc($result)){
       // echo var_dump($row);
       echo "<br>";
       echo $no. "Hello". $row['name']. "welcome to" . $row['dest'] ; 
       echo "<br>";
       $no = $no+1;
    } 
}
//Usage of WHERE Clause to Udpate Data 
echo "<br>";
$sql = "UPDATE `data1` SET `name` = 'Arbaz2' WHERE `sno` = 2";
$result = mysqli_query($conn, $sql);
$aff = mysqli_affected_rows($conn);
echo "<br>Number of affected rows: $aff <br>";
echo $result;

if($result){
    echo "<br>";
    echo "We Update the record successfully";
}
else {
    echo "We could not updated the result";
}
?>