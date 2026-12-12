
<!DOCTYPE html>
<html>
<head>
    <title>Registration Details</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $name = htmlspecialchars($_POST["name"]);
            $email = htmlspecialchars($_POST["email"]);
            $phone = htmlspecialchars($_POST["phone"]);
            $dob = htmlspecialchars($_POST["dob"]);
            $gender = htmlspecialchars($_POST["gender"]);
            $course = htmlspecialchars($_POST["course"]);
            $address = htmlspecialchars($_POST["address"]);
        ?>

            <h1>Registration Successful</h1>

            <div class="result">
                <h2>Submitted Details</h2>

                <p><b>Name:</b> <?php echo $name; ?></p>
                <p><b>Email:</b> <?php echo $email; ?></p>
                <p><b>Phone:</b> <?php echo $phone; ?></p>
                <p><b>Date of Birth:</b> <?php echo $dob; ?></p>
                <p><b>Gender:</b> <?php echo $gender; ?></p>
                <p><b>Course:</b> <?php echo $course; ?></p>
                <p><b>Address:</b> <?php echo $address; ?></p>
            </div>

        <?php
        } else {
        ?>

            <h1>Please submit the registration form first.</h1>

        <?php
        }
        ?>

        <br>
        <a href="index.html">Back to Registration Form</a>

    </div>
</body>
</html>
