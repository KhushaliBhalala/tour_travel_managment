
<?php
$conn = new mysqli("localhost", "root", "", "tour_travel");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "select pid, c.name AS category, s1, pname, l1, d1, des, i1, price from package p,cat1 c where c.id = p.id and  c.name = 'family'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package Display</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            text-align: left;
            padding: 10px;
        }
        th {
            background-color: #2c3e50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <th>Package ID</th>
            <th>Category</th>
            <th>Scope</th>
            <th>Name</th>
            <th>Location</th>
            <th>Duration</th>
            <th>Description</th>
            <th>Price</th>
            <th>Image</th>
        </tr>
        <?php
       
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['pid']}</td>
                        <td>{$row['category']}</td>
                        <td>{$row['s1']}</td>
                        <td>{$row['pname']}</td>
                        <td>{$row['l1']}</td>
                        <td>{$row['d1']}</td>
                        <td>{$row['des']}</td>
                        <td>{$row['price']}</td>
                     <td><img src='{$row['i1']}' alt='Package Image' style='width:100px;height:100px;'></td>



                      </tr>";
            }
        } else {
            echo "<tr><td colspan='10'>No packages found</td></tr>";
        }
        ?>
    </table>
</body>
</html>
