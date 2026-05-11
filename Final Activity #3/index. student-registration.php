<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>.error { color: red; }</style>
</head>
<body>

<?php
$nameErr = $emailErr = $genderErr = "";
$name = $email = $gender = $course = $message = "";
$hobbies = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = htmlspecialchars($_POST["name"]);
    }

    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = htmlspecialchars($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    if (empty($_POST["gender"])) {
        $genderErr = "Gender is required";
    } else {
        $gender = $_POST["gender"];
    }

    $course = $_POST["course"];
    $message = htmlspecialchars($_POST["message"]);
    if (isset($_POST["hobbies"])) {
        $hobbies = $_POST["hobbies"];
    }
}
?>

<h2>Student Registration Form</h2>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">  
    
    Name: <input type="text" name="name" value="">
    <span class="error">* <?php echo $nameErr;?></span>
    <br><br>

    E-mail: <input type="text" name="email"">
    <span class="error">* <?php echo $emailErr;?></span>
    <br><br>

    Course:
    <select name="course">
        <option value="BSIT" <?php if($course=="BSIT") echo "selected";?>>BSIT</option>
        <option value="CCS" <?php if($course=="CCS") echo "selected";?>>CCS</option>
        <option value="BSOA" <?php if($course=="BSOA") echo "selected";?>>BSOA</option>
        <option value="AHRT" <?php if($course=="AHRT") echo "selected";?>>AHRT</option>
    </select>
    <br><br>

    Gender:
    <input type="radio" name="gender" value="Female" <?php if($gender=="Female") echo "checked";?>>Female
    <input type="radio" name="gender" value="Male" <?php if($gender=="Male") echo "checked";?>>Male
    <span class="error">* <?php echo $genderErr;?></span>
    <br><br>

    Hobbies:
    <input type="checkbox" name="hobbies[]" value="Coding" <?php if(in_array("Coding", $hobbies)) echo "checked";?>> Coding
    <input type="checkbox" name="hobbies[]" value="Music" <?php if(in_array("Music", $hobbies)) echo "checked";?>> Music
    <br><br>

    Message: <br>
    <textarea name="message" rows="5" cols="40"></textarea>
    <br><br>

    <input type="submit" name="submit" value="Submit">  
    <input type="reset">
</form>

<hr>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && $nameErr == "" && $emailErr == "" && $genderErr == "") {
    echo "<h3>Your Submitted Info:</h3>";
    echo "<b>Name:</b> " . $name . "<br>";
    echo "<b>Email:</b> " . $email . "<br>";
    echo "<b>Course:</b> " . $course . "<br>";
    echo "<b>Gender:</b> " . $gender . "<br>";
    echo "<b>Hobbies:</b> " . implode(", ", $hobbies) . "<br>";
    echo "<b>Message:</b> " . $message;
}
?>
</body> </HTML>