<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host     = "localhost";
$user     = "";
$password = "";
$dbname   = "db";

$mysqli = new mysqli($host, $user, $password, $dbname);

if ($mysqli->connect_errno) {
    die("Connection failed: " . $mysqli->connect_error);
}

$mode         = $_GET['mode'] ?? "";
$categoryName = $_GET['categorySearch'] ?? "";
$platformName = $_GET['platformSearch'] ?? "";
$gameName     = $_GET['gameSearch'] ?? "";
$customQuery  = $_GET['customQuery'] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gaming Search</title>
    <style>
        <?php include_once 'CSS/quoteMaker.css'; ?>
	<?php include_once 'CSS/main.css'; ?>
    </style>
</head>
<body>

<h1>Gaming Search</h1>
<p class="names">Team Members:</p>
<center>
<a href="extraFunctionality.php">This is a link to our extra functionality page</a>
</center>

<div id="quote-box"></div>
<?php include_once 'quoteMaker.php'; ?>

<hr>


<h3>Relations:</h3>

<div class="the-other-button-column" style="display:flex; flex-wrap:wrap;">
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="videoGame">
            <button type="submit">videoGame</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="review">
            <button type="submit">review</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="Category">
            <button type="submit">Category</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="describedByCategory">
            <button type="submit">describedByCategory</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="DLC_Expansion">
            <button type="submit">DLC_Expansion</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="hasDLC">
            <button type="submit">hasDLC</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="Media">
            <button type="submit">Media</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="file">
            <button type="submit">file</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="socialMedia">
            <button type="submit">socialMedia</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="hasGameMedia">
            <button type="submit">hasGameMedia</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="hasDLCMedia">
            <button type="submit">hasDLCMedia</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="developerStudio">
            <button type="submit">developerStudio</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="developedBy">
            <button type="submit">developedBy</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="Publisher">
            <button type="submit">Publisher</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="publishedBy">
            <button type="submit">publishedBy</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="Platform">
            <button type="submit">Platform</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="MobileDevices">
            <button type="submit">MobileDevices</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="PCs">
            <button type="submit">PCs</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="Consoles">
            <button type="submit">Consoles</button>
        </form>
        <form method="get" action="result.php">
            <input type="hidden" name="mode" value="supportsPlatform">
            <button type="submit">supportsPlatform</button>
        </form>
</div>



<hr>


<h3>Queries</h3>

<div class="button-column">

    <form method="get" action="result.php">
        <input type="hidden" name="mode" value="query1">
        <button class="side-button">All Games</button>
        <p style="display:inline;">&lt;This button retrieves information about all the games in the database with their respective studio and publisher information.&gt;</p>
    </form>

    <form method="get" action="result.php">
        <input type="hidden" name="mode" value="query2">
        <button class="side-button">A Fun Review</button>
        <p style="display:inline;">&lt;This button displays all games that have the term fun being used in their respective review descriptions.&gt;</p>
    </form>

    <form method="get" action="result.php">
        <input type="hidden" name="mode" value="query3">
        <button class="side-button">Action Games</button>
        <p style="display:inline;">&lt;This button provides info on games that belong to the action category of the database.&gt;</p>
    </form>

    <form method="get" action="result.php">
        <input type="hidden" name="mode" value="query4">
        <button class="side-button">Highest Quality Game Media</button>
        <p style="display:inline;">&lt;This button provides all the highest-rated games based on their media content.&gt;</p>
    </form>

    <form method="get" action="result.php">
        <input type="hidden" name="mode" value="query5">
        <button class="side-button">Spider-Man games</button>
        <p style="display:inline;">&lt;This button results in all the Spider-Man games in the database for their respective consoles.&gt;</p>
    </form>

    <form method="get" action="result.php">
        <input type="hidden" name="mode" value="query6">
        <button class="side-button">Xbox Games</button>
        <p style="display:inline;">&lt;This button retrieves all the games supported on the Xbox console.&gt;</p>
    </form>

    <form method="get" action="result.php">
        <input type="hidden" name="mode" value="query7">
        <button class="side-button">Average Price</button>
        <p style="display:inline;">&lt;This button provides the average price of all mobile and console devices combined respectively.&gt;</p>
    </form>


<hr>


<h3>Ad-hoc Query:</h3>

<p><strong>Please enter your query here:</strong></p>

<form method="post" action="result.php?mode=customQuery">
    <input name="query" placeholder="Enter Custom Query" size="100">
    <table align="center">
        <tr>
            <button class="side-button">Run Custom Query</button>
        </tr>
        <tr>
            <button class="side-button" type="reset">Clear</button>
        </tr>
    </table>
</form>

</body>
</html>

