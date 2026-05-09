<?php
//note we need to go up 1 more directory
require(__DIR__ . "/../../../partials/nav.php");

if (!has_role("Admin")) {
    flash("You don't have permission to view this page", "warning");
    die(header("Location: " . get_url("landing.php")));
}

$limit = se($_GET, "limit", 100, false);
$limit = intval($limit);
if ($limit < 1) {
    $limit = 1;
} else if ($limit > 100 || $limit < 0) {
    $limit = 10;
}
$search    = trim(se($_GET, "search", "", false));
$where_sql = "";
$params    = [];
 
if ($search !== "") {
    $like = "%" . $search . "%";
    $where_sql = "WHERE (
        airport_name LIKE :s1
        OR city         LIKE :s2
        OR state_region LIKE :s3
        OR country_name LIKE :s4
        OR country_code LIKE :s5
        OR icao         LIKE :s6
    )";
    $params = [
        ":s1" => $like,
        ":s2" => $like,
        ":s3" => $like,
        ":s4" => $like,
        ":s5" => $like,
        ":s6" => $like,
    ];
}

$query = "SELECT id, icao, iata, airport_name, city, state_region, country_code, country_name, latitude, longitude, timezone, is_api 
FROM `IT202-SP26-Airports`
$where_sql
ORDER BY created DESC
LIMIT :limit";
$db = getDB();
$stmt = $db->prepare($query);
$results = [];
try {
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, PDO::PARAM_STR);
    }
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
$current_url = urlencode($_SERVER["REQUEST_URI"]);
?>
<div class="container-fluid">
    <h3>List Airports</h3>
    <form method="GET" action="" class="d-flex gap-2 mb-3 w-auto bg-transparent border-0 h-auto">
        <h5>Filter or Search for Airports</h5>
            <input type="text" name="search" class="form-control"
                placeholder="Search by name, city, state, country, or ICAO..."
                value="<?php echo htmlspecialchars($search); ?>">
            <input type="hidden" name="limit" value="<?php echo htmlspecialchars($limit); ?>">
            <label class="form-label" for="limit">Limit (1-100)</label>
            <input type="number" id="limit" name="limit" class="form-control" 
               value="<?php echo htmlspecialchars($limit); ?>">
            <button type="submit" class="btn btn-success text-nowrap m-2">Search</button>
            <?php if ($search !== "") : ?>
                <a href="?" class="btn btn-outline-danger text-nowrap m-2">Clear</a>
            <?php endif; ?>
        </form>    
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
                <td class="text-nowrap">
                    <a class="btn btn-sm btn-outline-primary me-1"
                       href="<?php echo get_url('admin/view_airport.php'); ?>?id=<?php se($record, 'id'); ?>">
                        View
                    </a>
                    <a class="btn btn-sm btn-outline-secondary me-1"
                       href="<?php echo get_url('admin/edit_airport.php'); ?>?id=<?php se($record, 'id'); ?>">
                        Edit
                    </a>
                    <?php if (has_role("Admin")) : ?>
                    <a class="btn btn-sm btn-outline-danger"
                       href="<?php echo get_url('admin/delete_airport.php'); ?>?id=<?php se($record, 'id'); ?>&amp;ref=<?php echo $current_url; ?>">
                        Delete
                    </a>
                    <?php endif; ?>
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
