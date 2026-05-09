<?php
require(__DIR__ . "/../../../partials/nav.php");

if (!has_role("Admin")) {
    flash("You don't have permission to perform this action", "warning");
    die(header("Location: " . get_url("landing.php")));
}

$id = se($_GET, "id", null, false);
if (!$id || !is_numeric($id) || intval($id) < 1) {
    flash("Invalid or missing airport ID", "danger");
    die(header("Location: " . get_url("admin/list_airport.php")));
}
$id = intval($id);
$ref_raw     = se($_GET, "ref", null, false);
$redirect_to = $ref_raw
    ? urldecode($ref_raw)
    : get_url("admin/list_airport.php");

$db   = getDB();
$stmt = $db->prepare(
    "SELECT id, icao, iata, airport_name, city, country_name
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
    error_log("Error fetching airport for deletion: " . var_export($e, true));
    flash("An unexpected error occurred", "danger");
    die(header("Location: " . get_url("admin/list_airport.php")));
}
if (!$airport) {
    flash("No airport found with ID $id &mdash; nothing was deleted", "warning");
    die(header("Location: " . get_url("admin/list_airport.php")));
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["confirm_delete"])) {
    $del = $db->prepare("DELETE FROM `IT202-SP26-Airports` WHERE id = :id LIMIT 1");
    try {
        $del->bindValue(":id", $id, PDO::PARAM_INT);
        $del->execute();

        $name = htmlspecialchars(se($airport, "airport_name", "Airport #$id", false));
        flash("\"$name\" was successfully deleted", "success");
        die(header("Location: " . $redirect_to));

    } catch (PDOException $e) {
        error_log("Error deleting airport id=$id: " . var_export($e, true));
        flash("An error occurred and the airport could not be deleted", "danger");
        die(header("Location: " . $redirect_to));
    }
}

$airport_name  = htmlspecialchars(se($airport, "airport_name",  "Unknown", false));
$airport_icao  = htmlspecialchars(se($airport, "icao",          "N/A",     false));
$airport_iata  = htmlspecialchars(se($airport, "iata",          "N/A",     false));
$airport_city  = htmlspecialchars(se($airport, "city",          "",        false));
$airport_cname = htmlspecialchars(se($airport, "country_name",  "",        false));
$location      = implode(", ", array_filter([$airport_city, $airport_cname])) ?: "Unknown location";
?>

<div class="container py-5" style="max-width: 540px;">
    <div class="card border-1 shadow-sm overflow-hidden">
        <div class="card-header bg-danger text-white d-flex align-items-center gap-3 py-3">
            <div>
                <h5 class="mb-0 fw-bold">Confirm Deletion</h5>
            </div>
        </div>

        <div class="card-body">
            <div class="alert alert-danger py-2 mb-3">
                <p class="fw-bold mb-1">
                    <?php echo $airport_name; ?>
                    <span class="badge bg-dark ms-1 font-monospace">#<?php echo $id; ?></span>
                </p>
                <div class="d-flex flex-wrap gap-3 small text-muted">
                    <span><strong>ICAO:</strong> <?php echo $airport_icao; ?></span>
                    <span><strong>IATA:</strong> <?php echo $airport_iata; ?></span>
                    <span><strong>Location:</strong> <?php echo $location; ?></span>
                </div>
            </div>

            <p class="text-secondary small mb-4">
                You are about to <strong class="text-danger">permanently delete</strong> this airport record.
                Any data associated with this entry will be lost. There is <strong class="text-danger">no undo</strong>.
            </p>

            <div class="d-flex justify-content-center align-items-center gap-2">
                <a class="btn btn-secondary h-25 m-0"
                   href="<?php echo htmlspecialchars($redirect_to); ?>">
                    Cancel
                </a>

                <form method="POST"
                      action="<?php echo get_url('admin/delete_airport.php'); ?>?id=<?php echo $id; ?>&amp;ref=<?php echo urlencode($redirect_to); ?>"
                      class="m-0 h-25 bg-transparent border-0">
                    <button type="submit" name="confirm_delete" value="1" class="btn btn-danger w-auto">
                        Confirm Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once(__DIR__ . "/../../../partials/flash.php"); ?>