<?php
//note we need to go up 1 more directory
require(__DIR__ . "/../../../partials/nav.php");

if (!has_role("Admin")) {
    flash("You don't have permission to view this page", "warning");
    die(header("Location: " . get_url("landing.php")));
}
?>

<?php
$id = se($_GET, "id", -1, false);
//TODO handle stock fetch
if (isset($_POST["icao"])) {
    foreach ($_POST as $k => $v) {
        if (!in_array($k, ["airport_name", "city", "state_region", "country_name", "icao"])) {
            unset($_POST[$k]);
        }
        $airport = $_POST;
        error_log("Cleaned up POST: " . var_export($airport, true));
    }
    // Ideally only the table name should need to change for most queries
    //update data
    $db = getDB();
    $query = "UPDATE `IT202-SP26-Airports` SET ";

    $params = [];
    //per record
    foreach ($airport as $k => $v) {

        if ($params) {
            $query .= ",";
        }
        //be sure $k is trusted as this is a source of sql 
        // can do any data transformation here
        // Note: backticks are wrapped around the key incase your column
        //names use reserved sql keywords
        $query .= "`$k`=:$k";
        $params[":$k"] = $v;
        if(in_array($k, ["icao", "airport_name"])) {
            $params[":$k"] = strtoupper($v); // ensure symbol is uppercase
        }
    }

    $query .= " WHERE id = :id";
    $params[":id"] = $id;
    error_log("Query: " . $query);
    error_log("Params: " . var_export($params, true));
    try {
        $stmt = $db->prepare($query);
        $stmt->execute($params);
        flash("Updated record ", "success");
    } catch (PDOException $e) {
        error_log("Something broke with the query" . var_export($e, true));
        flash("An error occurred", "danger");
    }
}

$airport = [];
if ($id > -1) {
    //fetch
    $db = getDB();
    $query = "SELECT id, icao, iata, airport_name, city, state_region, country_code, country_name, latitude, longitude, timezone, is_api FROM `IT202-SP26-Airports` WHERE id = :id";
    try {
        $stmt = $db->prepare($query);
        $stmt->execute([":id" => $id]);
        $r = $stmt->fetch();
        if ($r) {
            $airport = $r;
        }
    } catch (PDOException $e) {
        error_log("Error fetching record: " . var_export($e, true));
        flash("Error fetching record", "danger");
    }
} else {
    flash("Invalid id passed", "danger");
    die(header("Location:" . get_url("admin/list_airport.php")));
}

$form = [
    [
        "type" => "text",
        "id" => "airport_name",
        "name" => "airport_name",
        "label" => "Airport Name",
        "rules" => ["required" => true]
    ],
    [
        "type" => "text",
        "id" => "city",
        "name" => "city",
        "label" => "Airport City",
        "rules" => ["required" => true]
    ],
    [
        "type" => "text",
        "id" => "state_region",
        "name" => "state_region",
        "label" => "Airport State",
        "rules" => ["required" => true]
    ],
    [
        "type" => "text",
        "id" => "country_name",
        "name" => "country_name",
        "label" => "Airport Country",
        "rules" => ["required" => true]
    ],
    [
        "type" => "text",
        "id" => "icao",
        "name" => "icao",
        "label" => "ICAO",
        "rules" => ["required" => true, "maxlength" => 4]
    ]
];
?>
<div class="container-fluid">
    <h3>Edit Airport</h3>
    <form method="POST">
        <div class="mb-3">
            <label for="airport_name">Airport Name</label>
            <input type="text" name="airport_name" id="airport_name" placeholder="Airport Name" required>
        </div>
        <div class="mb-3">
            <label for="city">Airport City</label>
            <input type="text" name="city" id="city" placeholder="Airport City" required>
        </div>
        <div class="mb-3">
            <label for="state_region">Airport State</label>
            <input type="text" name="state_region" id="state_region" placeholder="Airport State" required>
        </div>
        <div class="mb-3">
            <label for="country_name">Airport Country</label>
            <input type="text" name="country_name" id="country_name" placeholder="Airport Country" required>
        </div>
        <div class="mb-3">
            <label for="icao">ICAO</label>
            <input type="text" maxlength="4" name="icao" id="icao" placeholder="ICAO" required value="<?php se($airport, "icao"); ?>">
        </div>
        <input type="submit" value="Update" class="btn btn-primary">
    </form>

</div>


<?php
//note we need to go up 1 more directory
require_once(__DIR__ . "/../../../partials/flash.php");
?>