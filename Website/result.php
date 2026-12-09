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
?>
<?php
$customQuery = $_POST["query"] ?? "";
?>

<center>
<a href="main.php">This is a link to the main page</a>
</center>

<?php
// If no mode selected
if (empty($_GET)) {
        echo "<h1>ERROR: NO MODE SELECTED!</h1>";
}

switch ($mode) {
        case 'videoGame':
            $plainText="SELECT * FROM videoGame;";
                break;
        case 'review':
            $plainText="SELECT * FROM review;";
                break;
        case 'Category':
            $plainText="SELECT * FROM Category;";
                break;
        case 'describedByCategory':
            $plainText="SELECT * FROM describedByCategory;";
                break;
        case 'DLC_Expansion':
            $plainText="SELECT * FROM DLC_Expansion;";
                break;
        case 'hasDLC':
            $plainText="SELECT * FROM hasDLC;";
                break;
        case 'Media':
            $plainText="SELECT * FROM Media;";
                break;
        case 'file':
            $plainText="SELECT * FROM file;";
                break;
        case 'socialMedia':
            $plainText="SELECT * FROM socialMedia;";
                break;
        case 'hasGameMedia':
            $plainText="SELECT * FROM hasGameMedia;";
                break;
        case 'hasDLCMedia':
            $plainText="SELECT * FROM hasDLCMedia;";
                break;
        case 'developerStudio':
            $plainText="SELECT * FROM developerStudio;";
                break;
        case 'developedBy':
            $plainText="SELECT * FROM developedBy;";
                break;
        case 'Publisher':
            $plainText="SELECT * FROM Publisher;";
                break;
        case 'publishedBy':
            $plainText="SELECT * FROM publishedBy;";
                break;
        case 'Platform':
            $plainText="SELECT * FROM Platform;";
                break;
        case 'MobileDevices':
            $plainText="SELECT * FROM MobileDevices;";
                break;
        case 'PCs':
            $plainText="SELECT * FROM PCs;";
                break;
        case 'Consoles':
            $plainText="SELECT * FROM Consoles;";
                break;
        case 'supportsPlatform':
            $plainText="SELECT * FROM supportsPlatform;";
                break;
	case 'query1':
		$plainText = <<<'QUERY'
			SELECT V.gameName, DS.studioName, P.publishername
			FROM videoGame V, developedBy DB, developerStudio DS, publishedBy PB, Publisher P
			WHERE V.gameID = DB.gameID
			AND DB.studioID = DS.studioID
			AND V.gameID = PB.gameID
			AND PB.publisherID = P.publisherID;
			QUERY;
		break;
	case 'query2':
		$plainText = <<<'QUERY'
			SELECT V.gameName, R.reviewContent
			FROM videoGame V, review R
			WHERE V.gameID = R.gameID
			AND R.rating >= 9
			AND R.reviewContent LIKE "%fun%"
			QUERY;
		break;
        case 'query3':
            $plainText = <<<'QUERY'
                    SELECT V.gameName, C.categoryName
                    FROM videoGame V, describedByCategory DC, Category C
                    WHERE (V.gameID = DC.gameID) 
                    AND (DC.categoryID = C.categoryID)
                    AND (C.categoryName LIKE ('%action%'));
                    QUERY;
                break;
        case 'query4':
            $plainText = <<<'QUERY'
                    SELECT V.gameName, M.rating
                    FROM videoGame V, hasGameMedia H, Media M
                    WHERE V.gameID = H.gameID
                    AND H.mediaID = M.mediaID
                    ORDER BY M.rating DESC;
                    QUERY;
                break;
        case 'query5':
            $plainText = <<<'QUERY'
                    SELECT V.gameName, P.platformName
                    FROM videoGame V, Platform P, supportsPlatform S
                    WHERE ( V.gameID = S.gameID ) AND ( S.platformID = P.platformID)
                    AND ( V.gameName LIKE "%spider%" );
                    QUERY;
                break;
        case 'query6':
            $plainText = <<<'QUERY'
                    Select P.platformName, V.gameName
                    FROM videoGame V, Platform P, supportsPlatform S
                    WHERE ( V.gameID = S.gameID ) AND ( S.platformID = P.platformID)
                    AND ( P.platformName LIKE "%xbox%" );
                    QUERY;
                break;
        case 'query7':
                $plainText = <<<'QUERY'
                    Select "Average Prices" as Platform,
                    AVG(((M.highestPrice - M.lowestPrice)/2)+M.lowestPrice) as MobileDevices,
                    AVG(((C.highestPrice - C.lowestPrice)/2)+C.lowestPrice) as Consoles
                    FROM MobileDevices M, Consoles C;
                    QUERY;
                break;
	case 'customQuery':
		$plainText = $customQuery;
		break;
	default:
		$plainText = null;
		break;
}
$stmt = $mysqli->prepare($plainText);
?>

<!-- Print Query At top -->
<?php
echo "<h1>".$plainText."</h1>";
?>

<hr>


<!-- Executing Query, Creating Table -->
<?php
$stmt->execute();
$result = $stmt->get_result();

// If Query Errors, Stop
if (!$result) {
    die("Query error: " . $mysqli->error);
}

// If Query is successful UPDATE/DELETE/INSERT
if (gettype($result) == 'boolean') {
	die("Query Successful");
}

// Fetch Header fields
$fields = $result->fetch_fields();

// Create tbl
echo "<table border='1' cellpadding='6'>";
	// Print coln names
	echo "<tr>";
	foreach ($fields as $f) {
		echo "<th>" . htmlspecialchars($f->name) . "</th>";
	}
	echo "</tr>";

	// Print data rows
	while ($row = $result->fetch_assoc()) {
        	echo "<tr>";
		foreach ($row as $val) {

            		echo "<td>" . $val . "</td>";
        	}
        	echo "</tr>";
	}
$mysqli->close();
?>
