<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BANK OF STUDENT (BOS)</title>
    <link rel="stylesheet" href="signin.css">
</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="logo">
        <img src="bank3.jpg" alt="logo">
    </div>
    <h1>BANK OF STUDENT (BOS)</h1>
</div>

<!-- MAIN CONTENT -->
<div class="container">

    <!-- LOGIN CARD -->

    


    <div class="login-card">
        

        <form action="sign_in_final.php" method="POST">
            <h2>Sign In</h2>

        <label>First Name</label>
        <input type="text" placeholder="Enter your first name">

    <label>Phone Number</label>
    <input type="text" name="phone" placeholder="Enter your phone number" required>

    <button type="submit">Enter</button><br><br>
</form>

        <!-- <label>Phone Number</label>
        <input type="text" name="phone" placeholder="Enter your phone number" required> -->

        <!-- <input type="password" placeholder="Enter your password"> -->
                <!-- <button onclick="window.location.href='sign_in_final.php'">Enter</button><br><br> -->

                                <!-- <button >Enter</button><br><br> -->



        <button onclick="window.location.href='index.php'">Sign Up</button>
    </div>

    <!-- IMAGE -->
    <div class="image-box">
        <img src="bank.jpg" alt="Bank">
    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    © 2026 Bank of Student | Designed by Group 6
</div>

</body>
</html>