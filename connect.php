<?php
$servername = "localhost"; // XAMPP MySQL server
$username = "root";        // default XAMPP MySQL username
$password = "";            // default is empty
$database = "LMS";     // your database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully";

//insert admin 
$sql='INSERT INTO UserTable VALUES (2, "Admin", "Shirley", "Shu", "admin@gmail.com", "Mypassword1!")';


?>
<!-- Test database query -->
<?php
$sql="SELECT * FROM BookTable";
$result=$conn->query($sql);
mysqli_close($conn);
    if ($result->num_rows>0)
    {
        while($row=$result->fetch_assoc()) {?>
<div>
<h2>Book Details</h2>
<p> ID - <?=$row['BookID']?></p>
<p> Title - <?=$row['Title']?></p>
<p> Author - <?=$row['Author']?></p>
<p> Publisher - <?=$row['Publisher']?></p>
</div>
 
    
<?php }}  else { ?> <p>No book found<p> <?php } ?>

