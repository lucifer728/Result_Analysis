<?php
$conn = new mysqli("localhost","root","","cse_database");
$res = $conn->query("DESCRIBE first_sub_1");
while($row = $res->fetch_assoc()){
    echo $row['Field'] . "<br>";
}
?>
