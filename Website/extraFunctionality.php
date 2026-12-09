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

$mode = $_GET['mode'] ?? "";
$categoryName = $_GET['categorySearch'] ?? "";
$platformName = $_GET['platformSearch'] ?? "";
$gameName = $_GET['gameSearch'] ?? "";
$customQuery = $_GET['customQuery'] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
	<style>
	<?php include_once 'CSS/main.css';?>
	<?php include_once 'CSS/quoteMaker.css';?>
	</style>
</head>

<body>

<h1>Gaming Search</h1>

<center>
<a href="main.php">This is a link to the main page</a>
</center>

<form method="get">
    <div align="center">
    <input type="hidden" name="mode" value="customQuery">
    <table align="center">
        <tr>
            <button class="side-button">Run Custom Query</button>
        </tr>
        <tr>
            <button class="side-button" type="reset">Clear</button>
        </tr>
    </table>
    <input name="customQuery" placeholder="Enter Custom Query" size="170">
    </div>
</form>

<div class="extra-button-column">
    <form method="get">
        <input type="hidden" name="mode" value="getCategory">
        <button class="side-button">getCategory</button>
	<input name="categorySearch" placeholder="Search Category...">
        <p style="display: inline-block;">(i.e. Action, RPG, Fantasy..)</p>
    </form>
    <p class="line-thing">|<p>
    <form method="get">
        <input type="hidden" name="mode" value="getPlatform">
        <button class="side-button">Platforms</button>
	<input name="platformSearch" placeholder="Platform Name">
        <p style="display: inline-block;">(i.e xbox, ps4, switch)</p>
    </form>
    <p class="line-thing">|<p>
    <form method="get">
        <input type="hidden" name="mode" value="findGame">
        <button class="side-button">Find Game</button>
	<input name="gameSearch" placeholder="Game Name">
        <p style="display: inline-block;">(Enter a game and see which platforms supports it)</p>
    </form>

</div>

<div id="quote-box"></div>
<?php include_once 'quoteMaker.php';?>

<hr>

<h2>Query Result</h2>

<div class="resultBox">

<?php
if (!empty($_GET)) {
    switch ($mode) {
	case 'getCategory':
               if ($categoryName === ""){
		$stmt = $mysqli->prepare("SELECT C.categoryName, C.description
                                FROM videoGame V, describedByCategory D, Category C
                                WHERE (V.gameID = D.gameID)
                                AND (D.categoryID = C.categoryID)
                                GROUP BY C.CategoryName
                                ORDER BY C.categoryName");
		$stmt->execute();
		$result = $stmt->get_result();
		break;}
                else {
                $stmt = $mysqli->prepare("SELECT V.gameName, C.categoryName, V.gameDescription
                                FROM videoGame V, describedByCategory D, Category C
                                WHERE (V.gameID = D.gameID)
                                AND (D.categoryID = C.categoryID)
                                AND (C.categoryName LIKE ?)
                                ORDER BY C.categoryName");
                $categoryName = "%".$categoryName."%";
                $stmt->bind_param('s', $categoryName);
                $stmt->execute();
                $result = $stmt->get_result();
                break;}
    case 'getGames':
		$stmt = $mysqli->prepare('SELECT V.gameName, V.releaseDate, V.gameDescription, V.ESRB_Rating, DS.studioName, P.publisherName
                                FROM videoGame V, developedBy DB, developerStudio DS, publishedBy PB, Publisher P
                                WHERE V.gameID = DB.gameID
                                AND DB.studioID = DS.studioID
                                AND V.gameID = PB.gameID
                                AND PB.publisherID = P.publisherID;');
		$stmt->execute();
		$result = $stmt->get_result();
		break;
    case 'getReviews':
		$stmt = $mysqli->prepare('SELECT V.gameName, R.reviewContent, R.rating
                                  FROM videoGame V, review R
                                  WHERE V.gameID = R.gameID
                                  AND R.rating >= 9');
		$stmt->execute();
		$result = $stmt->get_result();
		break;
    case 'getMedia':
		$stmt = $mysqli->prepare('SELECT V.gameName, M.rating, M.url
                                  FROM videoGame V, hasGameMedia H, Media M
                                  WHERE V.gameID = H.gameID
                                  AND H.mediaID = M.mediaID');
		$stmt->execute();
		$result = $stmt->get_result();
	    break;
        case 'getPlatform':
                $stmt = $mysqli->prepare("
                            Select P.platformName, P.highestPrice, P.releaseYear, V.gameName
                            FROM videoGame V, Platform P, supportsPlatform S
                            WHERE ( V.gameID = S.gameID ) AND ( S.platformID = P.platformID)
                            AND ( P.platformName LIKE ? );
			                ");
		$platformName = "%".$platformName."%";
		$stmt->bind_param('s', $platformName);
		$stmt->execute();
		$result = $stmt->get_result();
		break;
        case 'findGame':
		$stmt = $mysqli->prepare("
                                SELECT V.gameName, P.platformName, P.highestPrice, P.releaseYear
                                FROM videoGame V, Platform P, supportsPlatform S
                                WHERE ( V.gameID = S.gameID ) AND ( S.platformID = P.platformID)
                                AND ( V.gameName LIKE ? );
                                ");
		$gameName = "%".$gameName."%";
		$stmt->bind_param('s', $gameName);
		$stmt->execute();
		$result = $stmt->get_result();
		break;
	case 'customQuery':
		$result = $mysqli->query($customQuery);
		break;
	default:
		break;
    }

    if (!$result) {
        die("Query error: " . $mysqli->error);
    }

    if (gettype($result) == 'boolean') {
	die("Query Successful");
    }

    // fetch header fields
    $fields = $result->fetch_fields();

    // print column names
    echo "<table border='1' cellpadding='6'><tr>";
    foreach ($fields as $f) {
        echo "<th>" . htmlspecialchars($f->name) . "</th>";
    }
    echo "</tr>";

    // print data rows
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $val) {
            echo "<td>" . htmlspecialchars($val) . "</td>";
        }
        echo "</tr>";
    }

    echo "</table>";

    $result->free();
}

$mysqli->close();
?>

</div>

</body>
</html>
