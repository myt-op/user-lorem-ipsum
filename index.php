<?php 
spl_autoload_extensions(".php");
spl_autoload_register(function($class){
    $file = __DIR__ . "/" . str_replace("\\", "/", $class). ".php";
    if(file_exists($file)) include($file);
});

require_once "vendor/autoload.php";

use Helpers\RandomGenerator;

$min = $_GET["min"] ?? 5;
$max = $_GET["max"] ?? 20;

$min = (int)$min;
$max = (int)$max;

$users = RandomGenerator::users($min, $max);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profiles</title>

    <link rel = "stylesheet" href = "css/styles.css">
    
</head>
<body>

<h1>User Profiles</h1>

<?php foreach ($users as $user): ?>
    <?= $user->toHTML(); ?>
<?php endforeach; ?>

</body>
</html>

