<?php
//note we need to go up 1 more directory
require(__DIR__ . "/../../../partials/nav.php");

if (!has_role("Admin")) {
    flash("You don't have permission to view this page", "warning");
    die(header("Location: " . get_url("landing.php")));
}

$limit = se($_GET, "limit", 100, false);
$limit = intval($limit);

if ($limit < 1 || $limit > 100) {
    $limit = 10;
}

$query = "SELECT id, icao, iata, airport_name, city, state_region, country_code, country_name, latitude, longitude, timezone, is_api 
FROM `IT202-SP26-Airports`
ORDER BY created DESC
LIMIT :limit";
$db = getDB();
$stmt = $db->prepare($query);
$results = [];
try {
    $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
    $stmt->execute();
    $r = $stmt->fetchAll();
    if ($r) {
        $results = $r;
    }
} catch (PDOException $e) {
    error_log("Error fetching airports " . var_export($e, true));
    flash("Unhandled error occurred", "danger");
}
?>
<div class="container-fluid">
    <h3>List Airports</h3>
    <?php if (count($results) == 0) : ?>
    <p>No results to show</p>
<?php else : ?>
    <table class="table table-bordered">
        <?php foreach ($results as $index => $record) : ?>
            <?php if ($index == 0) : ?>
                <thead class="table-active">
                    <?php foreach ($record as $column => $value) : ?>
                        <th><?php se($column); ?></th>
                    <?php endforeach; ?>
                    <th>Actions</th>
                </thead>
            <?php endif; ?>
            <tr>
                <?php foreach ($record as $column => $value) : ?>
                    <td><?php se($value, null, "N/A"); ?></td>
                <?php endforeach; ?>


                <td>
                    <a href="<?php echo get_url("admin/edit_airport.php");?>?id=<?php se($record, "id"); ?>">Edit</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</div>

<?php
//note we need to go up 1 more directory
require_once(__DIR__ . "/../../../partials/flash.php");
?>