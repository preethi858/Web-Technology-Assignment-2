
<!DOCTYPE html>
<html>
<head>
    <title>Registration Details</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Registration Successful</h1>

        <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $name = htmlspecialchars($_POST["name"]);
            $email = htmlspecialchars($_POST["email"]);
            $phone = htmlspecialchars($_POST["phone"]);
            $dob = htmlspecialchars($_POST["dob"]);
            $gender = htmlspecialchars($_POST["gender"]);
            $course = htmlspecialchars($_POST["course"]);
            $address = htmlspecialchars($_POST["address"]);

            echo "<div class='result'>";

            echo "<h2>Submitted Details</h2>";

            echo "<p><b>Name:</b> $name</p>";
            echo "<p><b>Email:</b> $email</p>";
            echo "<p><b>Phone:</b> $phone</p>";
            echo "<p><b>Date of Birth:</b> $dob</p>";
            echo "<p><b>Gender:</b> $gender</p>";
            echo "<p><b>Course:</b> $course</p>";
            echo "<p><b>Address:</b> $address</p>";

            echo "</div>";

        } else {

            echo "<p>Please submit the registration form first.</p>";

        }

        ?>

        <br>
        <a href="index.html">Back to Registration Form</a>

    </div>

</body>
</html>
