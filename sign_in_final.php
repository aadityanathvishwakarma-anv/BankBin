<?php
// Connect to database
$connection = mysqli_connect("localhost", "root", "", "bank_project");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if phone was submitted
if (isset($_POST['phone'])) {

    $phone = mysqli_real_escape_string($connection, $_POST['phone']);

    // Search in your existing table = bank
    $sql = "SELECT * FROM bank WHERE Phone = '$phone' LIMIT 1";
    $result = mysqli_query($connection, $sql);

    // if (mysqli_num_rows($result) > 0) {

    //     // Phone found → show user info
    //     $user = mysqli_fetch_assoc($result);

    //     echo "<h2>Welcome Back!</h2>";
    //     echo "<p><strong>Name:</strong> " . $user['Name'] . "</p>";
    //     echo "<p><strong>Age:</strong> " . $user['Age'] . "</p>";
    //     echo "<p><strong>Gender:</strong> " . $user['Gender'] . "</p>";
    //     echo "<p><strong>Email:</strong> " . $user['Email'] . "</p>";
    //     echo "<p><strong>Phone:</strong> " . $user['Phone'] . "</p>";
    //     echo "<p><strong>Bio:</strong> " . $user['Other'] . "</p>";
    //     echo "<p><strong>Created On:</strong> " . $user['Date'] . "</p>";

    // } else {

    //     // Phone not found
    //     echo "<h3 style='color:red;'>Phone number not found!</h3>";
    //     echo "<a href='signin.php'>Try Again</a>";
    // }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BANK OF STUDENT</title>
    <link rel="stylesheet" href="welcome.css" />
  </head>
  <body>
    <div class="header">
      <div class="bank-logo-small"><img src="bank3.jpg" alt="" /></div>
      <div class="bank-name"><h2>BANK OF STUDENT </h2></div>
    </div>
    <div class="container">
      
      <?php
    if (mysqli_num_rows($result) > 0) {

        // Phone found → show user info
        $user = mysqli_fetch_assoc($result);

        echo "<h2>Welcome Back!</h2>";
        echo "<p><strong>Name:</strong> " . $user['Name'] . "</p>" ;
        echo "<p><strong>Age:</strong> " . $user['Age'] . "</p>";
        echo "<p><strong>Gender:</strong> " . $user['Gender'] . "</p>";
        echo "<p><strong>Email:</strong> " . $user['Email'] . "</p>";
        echo "<p><strong>Phone:</strong> " . $user['Phone'] . "</p>";
        echo "<p><strong>Bio:</strong> " . $user['Other'] . "</p>";
        echo "<p><strong>Created On:</strong> " . $user['Date'] . "</p>";

    } else {

        // Phone not found
        echo "<h3 style='color:red;'>Phone number not found!</h3>";
        echo "<a href='signin.php'>Try Again</a>";
    }

    // <a href="welcome.php" class="nav-button">Home</a>
    
    ?>



      <div class="bank-image-container">
        <img src="bank.jpg" alt="Bank Building" />
      </div>
    </div>
    <div class="footer-bar">
      <hr>@ group 6</hr>
    </div>
  </body>
</html>