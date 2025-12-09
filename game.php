<?php
session_start();

// Step 1: GET must exist
if (!isset($_GET['name']) || strlen($_GET['name']) < 1) {
    die("Name parameter missing");
}

// Step 2: Store GET into session
$_SESSION['name'] = $_GET['name'];
$name = $_SESSION['name'];

// Step 3: Logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Game settings
$names = array('Rock', 'Paper', 'Scissors');
$human = isset($_POST["human"]) ? $_POST['human'] + 0 : -1;
$computer = rand(0, 2);

function check($computer, $human) {
    if ($human == $computer) return "Tie";
    if (($human == 0 && $computer == 2) ||
        ($human == 1 && $computer == 0) ||
        ($human == 2 && $computer == 1)) return "You Win";
    return "You Lose";
}

$result = false;
if ($human >= 0 && $human <= 2) {
    $result = check($computer, $human);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Devansh Jain Rock Paper Scissors 7115d150 </title>
</head>
<body>
<h1>Rock Paper Scissors</h1>

<?php if (isset($name)) : ?>
    <p>Welcome: <?= htmlentities($name) ?></p>
    <!-- LOGIN-NAME: umsi@umich.edu -->
<?php endif; ?>
<form method="post">
<select name="human">
    <option value="-1">Select</option>
    <option value="0">Rock</option>
    <option value="1">Paper</option>
    <option value="2">Scissors</option>
    <option value="3">Test</option>
</select>
<input type="submit" value="Play">
<input type="submit" name="logout" value="Logout">
</form>

<pre>
<?php
if ($human == -1) {
    echo "Please select a strategy and press Play.\n";
} else if ($human == 3) {
    for ($c = 0; $c < 3; $c++) {
        for ($h = 0; $h < 3; $h++) {
            $r = check($c, $h);
            echo "Human={$names[$h]} Computer={$names[$c]} Result=$r\n";
        }
    }
} else {
    echo "Your Play={$names[$human]} Computer Play={$names[$computer]} Result=$result\n";
}
?>
</pre>

</body>
</html>
