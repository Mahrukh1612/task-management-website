<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST["username"]);
    $plan = htmlspecialchars($_POST["plan"]);

    $entry = "Name: $name | Plan: $plan | Date: " . date("Y-m-d H:i:s") . "\n";

    file_put_contents("subscriptions.txt", $entry, FILE_APPEND);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Subscription Successful</title>
</head>
<body style="font-family:Arial; text-align:center; margin-top:100px;">

<h2>✅ Subscription Successful</h2>
<p>Thank you <b><?php echo $name; ?></b></p>
<p>You subscribed to the <b><?php echo $plan; ?></b> plan.</p>

<a href="index.php">Go Back</a>

</body>
</html>
