<?php
//$conn = mysqli_connect("localhost", "root", "", "tms");
include("conn.php");
//include("conn.php");

if (isset($_GET['state_id'])) {
    $state_id = $_GET['state_id'];

    // Get state name
    $state_result = mysqli_query($con, "SELECT state_name FROM state WHERE state_id = '$state_id'");
    $state_row = mysqli_fetch_assoc($state_result);
    $state_name = $state_row['state_name'];

    echo "<h2 style='font-family:sans-serif; color:#007bff;'>Packages in $state_name</h2>";

    // Get cities of selected state
    $cities = mysqli_query($con, "SELECT * FROM city WHERE state_id = '$state_id'");

    echo "<div style='display:flex; flex-wrap:wrap; gap:20px;'>";

    while ($c = mysqli_fetch_assoc($cities)) {
        echo "<div style='width:250px; text-align:center; font-family:sans-serif;'>";
        echo "<a href='city_packages.php?city_id=" . $c['city_id'] . "' style='text-decoration:none; color:black;'>";
        echo "<img src='photoes/" . $c['city_image'] . "' style='width:100%; height:180px; object-fit:cover; border-radius:10px;'>";
        echo "<h3 style='margin-top:10px;'>" . $c['city_name'] . "</h3>";
        echo "</a>";
        echo "</div>";
    }

    echo "</div>";
} else {
    echo "<p>State not selected.</p>";
}
?>
