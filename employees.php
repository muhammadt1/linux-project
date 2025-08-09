<?php
$host = "localhost"; 
$username = "root";
$password = "Staae567?";
$db_name = "mydb";

try{
    //mariadb connection
    $pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //query to fetch data from table
    $query = "SELECT IDNum, FirstName, LastName, Position from Employees";
    $result = $pdo->query("$query");

    //display 
   echo "<h3>The team at FileZilla Theatres</h3>";
   echo "<table border='1' cellpadding='6' cellspacing='0'>";
   echo "<tr>
            <th>IDNum</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Position</th>
        </tr>";
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>
                <td>{$row['IDNum']}</td>
                <td>{$row['FirstName']}</td>
                <td>{$row['LastName']}</td>
                <td>{$row['Position']}</td>
            </tr>";
    }
    echo "</table>";
     $pdo = null;


}
catch(PDOException $e){
    echo "Database Error".$e->getMessage();
}

?>