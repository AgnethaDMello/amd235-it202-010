<?php
//note we need to go up 1 more directory
require(__DIR__ . "/../../../partials/nav.php");

if (!has_role("Admin")) {
    flash("You don't have permission to view this page", "warning");
    die(header("Location:" . get_url("landing.php")));
}
?>

<?php

//TODO handle stock fetch
if (isset($_POST["action"])) {
    $action = $_POST["action"];
    $keyword =  strtoupper(se($_POST, "airport_name", "", false));
    $airports = [];

    if ($action === "fetch") {
        if ($keyword) {
            $result = fetch_airport($keyword);

            error_log("Data from API" . var_export($result, true));
            if ($result) {
                $airports = $result; // helper function already sets "is_api"
            }
        } else {
            flash("You must provide a keyword", "warning");
        }
    } else if ($action === "create") {
        foreach ($_POST as $k => $v) {
            // remove keys that aren't part of your data
            // this is both for security and for our dynamic DB logic to work correctly
            // the keys must match the column names of your table
            if (!in_array($k, ["airport_name", "city", "state_region", "country_name", "icao"])) {
                unset($_POST[$k]);
            }
        }
        $_POST["is_api"] = 0;
        $airports = [$_POST]; // convert to array format so both fetch/create follow same shape
        error_log("Cleaned up POST: " . var_export($airports, true));
    }

    //insert data - Below should only really need the table name changes
    // the query building should work for all regular inserts
    if (count($airports) > 0) {
        $db = getDB();
        foreach ($airports as $row) {
            $required = ["airport_name", "city", "state_region", "country_name", "icao"];

            foreach ($required as $field) {
                if (empty($row[$field])) {
                    flash("Missing required field: $field", "danger");
                    continue 2;
                }
            }
            $columns = [];
            $placeholders = [];
            $params = [];
            foreach ($row as $k => $v) {
                if (!in_array($k, $required)) {
                    continue;
                }
                if ($v === "" || $v === null) {
                    continue;
                }
                if ($k === "icao") {
                    $v = strtoupper($v);
                }
                $columns[] = "`$k`";
                $placeholders[] = ":$k";
                $params[":$k"] = $v;
            }
            if (empty($columns)) {
                flash("No valid airport data to insert", "danger");
                continue;
            }
            $query = "INSERT INTO `IT202-SP26-Airports` (" .
                implode(",", $columns) .
                ") VALUES (" .
                implode(",", $placeholders) .
                ")";
            try {
                $stmt = $db->prepare($query);
                $stmt->execute($params);

                flash("Inserted record " . $db->lastInsertId(), "success");
            } catch (PDOException $e) {
                error_log("Insert error: " . $e->getMessage());
                flash("Failed to insert airport", "danger");
            }
        }
    } else {
        flash("No airport fetched or provided", "warning");
    }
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
    <h3>Create or Fetch Airport</h3>
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link bg-success" href="#" onclick="switchTab('create')">Fetch</a>
        </li>
        <li class="nav-item">
            <a class="nav-link bg-success" href="#" onclick="switchTab('fetch')">Create</a>
        </li>
    </ul>
    <div id="fetch" class="tab-target">
        <form method="POST">
            <div>
                <label for="keyword">Airport keyword</label>
                <input type="search" name="keyword" id="keyword" placeholder="Company keyword" required>
            </div>
            <input type="hidden" name="action" value="fetch">
            <input type="submit" value="Fetch" class="btn btn-primary">
        </form>
    </div>
    <div id="create" style="display: none;" class="tab-target">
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
                <input type="text" maxlength="4" name="icao" id="icao" placeholder="ICAO" required>
            </div>

            <input type="hidden" name="action" value="create">
            <input type="submit" value="Create" class="btn btn-primary">
        </form>
    </div>
</div>
<script>
    function switchTab(tab) {
        let target = document.getElementById(tab);
        if (target) {
            let eles = document.getElementsByClassName("tab-target");
            for (let ele of eles) {
                ele.style.display = (ele.id === tab) ? "none" : "block";
            }
        }
    }
</script>

<?php
//note we need to go up 1 more directory
require_once(__DIR__ . "/../../../partials/flash.php");
?>