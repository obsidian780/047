<!DOCTYPE html>
<html lang="en">
<head>
<title>Catering enquiry</title>
<meta name="viewport"
 content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<h1>Catering enquiry</h1>
<?php
$name = trim(filter_input(INPUT_POST, "name") ?? "");
$email = trim(filter_input(INPUT_POST, "email") ?? "");
$phone = trim(filter_input(INPUT_POST, "phone") ?? "");
$place = trim(filter_input(INPUT_POST, "place") ?? "");
$activity = trim(filter_input(INPUT_POST, "activity") ?? "");
$slot = trim(filter_input(INPUT_POST, "slot") ?? "");
$guests = trim(filter_input(INPUT_POST, "guests") ?? "");
$activities = ["Wedding", "Birthday", "Office lunch"];
$slots = ["Tea break", "Lunch", "Celebration"];
if ($name == "" || $place == "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^[6-9][0-9]{9}$/", $phone) ||
    !ctype_digit($guests) || $guests < 1 || $guests > 500 ||
    !in_array($activity, $activities, true) ||
    !in_array($slot, $slots, true)) {
    echo "<p>Please enter valid details.</p>";
} else {
    echo "<h2>Enquiry received</h2>";
    $details = [
    "Full name" => $name,
    "Email" => $email,
    "Mobile number" => $phone,
    "Event venue" => $place,
    "Event type" => $activity,
    "Menu" => $slot,
    "Guests" => $guests,
    ];
    echo "<table>";
    foreach ($details as $label => $value) {
        echo "<tr><th>$label</th><td>";
        echo htmlspecialchars($value);
        echo "</td></tr>";
    }
    echo "</table>";
}
?>
<p><a href="index.html">Back to form</a></p>
</main>
</body>
</html>
