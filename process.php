<!DOCTYPE html>
<html>
<head>
    <title>Registration Confirmation</title>
</head>
<body>

<?php
    if (!empty($_POST['student_name']) && !empty($_POST['student_email']) && !empty($_POST['event']) && !empty($_POST['year']) && !empty($_POST['student_message']) && !empty($_POST['secret'])) {
        $name = $_POST['student_name'];
        $email = $_POST['student_email'];
        $event = $_POST['event'];
        $year = $_POST['year'];
        $message = $_POST['student_message'];

        echo "<h1>You are now registerd for " . $event . "!</h1>";
        if($event == "Fox Day Scavenger Hunt"){
            echo "<p>Study your Rollins lore!</p>";
        } else if ($event == "Dance Battle With The Fox"){
            echo "<p>Practice those killer moves!</p>";
        } else if ($event == "Water Balloon Fight With Professors"){
            echo "<p>Get your swimsuits ready!</p>";
        } else if ($event == "Album signing with Sabrina Carpenter"){
            echo "<p>Prepare your merch!</p>";
        }

        echo "<p>Welcome to Fox Day, " . $name . "!</p>";
        echo "<p>Email: " . $email . "</p>";
        echo "<p>Event: " . $event . "</p>";
        echo "<p>Year: " . $year . "</p>";
        echo "<p>Message: " . $message . "</p>";
    } else{
            echo "<h1>Oh no, you seem to have left a field blank!</h1>";
            echo "<p>Please fill out all required fields to be included in the Fox Day adventure.</p>";
            echo "<a href='register.html'>Go back to registration</a>";
    }

?>
</body>
</html>