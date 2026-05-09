<?php
require(__DIR__ . "/../../../partials/nav.php");

if (!has_role("Admin")) {
    flash("You don't have permission to view this page", "warning");
    die(header("Location: " . get_url("landing.php")));
}

$id = se($_GET, "id", null, false);

if (!$id || !is_numeric($id) || intval($id) < 1) {
    flash("Invalid or missing airport ID", "danger");
    $ref = isset($_SERVER["HTTP_REFERER"]) ? $_SERVER["HTTP_REFERER"] : get_url("admin/list_airport.php");
    die(header("Location: " . $ref));
}

$id = intval($id);

$db   = getDB();
$stmt = $db->prepare(
    "SELECT id, api_id, icao, iata, airport_name, city, state_region,
            country_code, country_name, latitude, longitude, timezone,
            is_api, created, modified
     FROM `IT202-SP26-Airports`
     WHERE id = :id
     LIMIT 1"
);

$airport = null;
try {
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($r) {
        $airport = $r;
    }
} catch (PDOException $e) {
    error_log("Error fetching airport by id: " . var_export($e, true));
    flash("An unexpected error occurred while retrieving the airport", "danger");
    die(header("Location: " . get_url("admin/list_airport.php")));
}

if (!$airport) {
    flash("No airport found with ID $id", "warning");
    die(header("Location: " . get_url("admin/list_airport.php")));
}

$back = urlencode($_SERVER["REQUEST_URI"]);
?>

<div class="container py-4" style="max-width: 900px;">
    <div class="card text-bg-dark mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="mb-2 d-flex flex-wrap gap-2">
                    <?php if (!empty($airport["icao"])) : ?>
                        <span class="badge bg-warning text-dark"><?php se($airport, "icao"); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($airport["iata"])) : ?>
                        <span class="badge bg-secondary"><?php se($airport, "iata"); ?></span>
                    <?php endif; ?>
                    <?php if ($airport["is_api"]) : ?>
                        <span class="badge bg-success">API Source</span>
                    <?php else : ?>
                        <span class="badge bg-danger">Manual Entry</span>
                    <?php endif; ?>
                </div>

                <h1 class="card-title h3 mb-1"><?php se($airport, "airport_name"); ?></h1>

                <p class="card-text text-white-50 mb-0">
                    <?php
                    $parts = array_filter([
                        $airport["city"],
                        $airport["state_region"],
                        $airport["country_name"]
                    ]);
                    echo htmlspecialchars(implode(", ", $parts));
                    ?>
                </p>
            </div>

            <?php if (has_role("Admin")) : ?>
            <div class="d-flex gap-2 flex-shrink-0">
                <a class="btn btn-light btn-sm"
                   href="<?php echo get_url('admin/edit_airport.php'); ?>?id=<?php se($airport, 'id'); ?>">
                    &#9999; Edit
                </a>
                <a class="btn btn-danger btn-sm"
                   href="<?php echo get_url('admin/delete_airport.php'); ?>?id=<?php se($airport, 'id'); ?>&amp;ref=<?php echo $back; ?>">
                    &#128465; Delete
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-subtitle mb-1 text-muted text-uppercase small">Airport Name</h6>
                    <p class="card-text fw-semibold mb-0"><?php se($airport, "airport_name", "N/A"); ?></p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-subtitle mb-1 text-muted text-uppercase small">Location</h6>
                    <p class="card-text mb-0">
                        <?php
                        $city   = se($airport, "city",         null, false);
                        $region = se($airport, "state_region", null, false);
                        $cc     = se($airport, "country_code", null, false);
                        $cn     = se($airport, "country_name", null, false);
                        echo $city   ? htmlspecialchars($city)   . "<br>" : "";
                        echo $region ? htmlspecialchars($region) . "<br>" : "";
                        if ($cc || $cn) {
                            echo htmlspecialchars(implode(" - ", array_filter([$cc, $cn])));
                        }
                        if (!$city && !$region && !$cc && !$cn) {
                            echo '<span class="text-muted fst-italic">N/A</span>';
                        }
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-subtitle mb-1 text-muted text-uppercase small">ICAO Code</h6>
                    <p class="card-text mb-0">
                        <?php $icao = se($airport, "icao", null, false);
                        echo $icao
                            ? '<span class="badge bg-warning text-dark fs-6">' . htmlspecialchars($icao) . '</span>'
                            : '<span class="text-muted fst-italic">Not assigned</span>'; ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-subtitle mb-1 text-muted text-uppercase small">IATA Code</h6>
                    <p class="card-text mb-0">
                        <?php $iata = se($airport, "iata", null, false);
                        echo $iata
                            ? '<span class="badge bg-secondary fs-6">' . htmlspecialchars($iata) . '</span>'
                            : '<span class="text-muted fst-italic">Not assigned</span>'; ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-subtitle mb-1 text-muted text-uppercase small">Coordinates</h6>
                    <p class="card-text mb-0">
                        <?php
                        $lat = se($airport, "latitude",  null, false);
                        $lng = se($airport, "longitude", null, false);
                        if ($lat !== null && $lng !== null) {
                            echo '<span class="font-monospace">'
                               . htmlspecialchars($lat) . ', '
                               . htmlspecialchars($lng)
                               . '</span>';
                        } else {
                            echo '<span class="text-muted fst-italic">N/A</span>';
                        }
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-subtitle mb-1 text-muted text-uppercase small">Timezone</h6>
                    <p class="card-text mb-0">
                        <?php $tz = se($airport, "timezone", null, false);
                        echo $tz
                            ? '<span class="font-monospace">' . htmlspecialchars($tz) . '</span>'
                            : '<span class="text-muted fst-italic">N/A</span>'; ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-subtitle mb-1 text-muted text-uppercase small">Data Source</h6>
                    <p class="card-text mb-0">
                        <?php if ($airport["is_api"]) : ?>
                            <span class="badge bg-success">API Import</span>
                        <?php else : ?>
                            <span class="badge bg-danger">Manual Entry</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-subtitle mb-1 text-muted text-uppercase small">Internal ID / API ID</h6>
                    <p class="card-text mb-0 font-monospace">
                        #<?php se($airport, "id"); ?>
                        <?php $api_id = se($airport, "api_id", null, false);
                        if ($api_id) echo ' &mdash; ' . htmlspecialchars($api_id); ?>
                    </p>
                </div>
            </div>
        </div>

    </div>

    <p class="text-muted small border-top pt-3 mb-0">
        Created: <span class="font-monospace"><?php se($airport, "created", "Unknown"); ?></span>
        &nbsp;&bull;&nbsp;
        Last Modified: <span class="font-monospace"><?php se($airport, "modified", "Unknown"); ?></span>
    </p>

</div>

<?php require_once(__DIR__ . "/../../../partials/flash.php"); ?>