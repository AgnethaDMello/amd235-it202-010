<?php
require(__DIR__ . "/../../partials/nav.php");
error_log("Session: " . var_export($_SESSION, true));
?>
<h1 class="ms-3 my-3">Landing Page</h1>

<?php if(is_logged_in(true)):?>
    <p class="ms-3 my-3">Welcome, <?php echo get_username() ?>!</p>
<?php endif;?>

<?php
require(__DIR__."/../../partials/flash.php");
?>