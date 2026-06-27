<?php
// Ambil semua file PHP di folder ini
$files = glob("*.php");

// Hilangkan index.php sendiri
$files = array_filter($files, function($file) {
    return $file !== "index.php";
});
?>

<!DOCTYPE html>
<html>
<head>
<title>PHP File List</title>

<style>
body {
    background: #000;
    color: #00ff00;
    font-family: monospace;
    padding: 20px;
}

h1 {
    color: #00ff00;
    text-align: center;
}

.container {
    max-width: 600px;
    margin: auto;
}

.file {
    background: #111;
    border: 1px solid #00ff00;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
}

.file a {
    color: #ff0000;
    text-decoration: none;
    font-size: 18px;
}

.file a:hover {
    color: #00ff00;
}

.info {
    color: #00ff00;
    font-size: 12px;
}
</style>

</head>

<body>

<div class="container">

<h1>PHP FILE LIST</h1>

<?php
if(count($files) > 0){

    foreach($files as $file){

        echo "
        <div class='file'>
            <a href='$file'>$file</a>
            <div class='info'>
            Size : ".round(filesize($file)/1024,2)." KB
            </div>
        </div>";
    }

}else{

    echo "<p>Tidak ada file PHP ditemukan.</p>";

}

?>

</div>

</body>
</html>




