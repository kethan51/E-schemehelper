<?php
include 'db.php';

$query = "SELECT * FROM scheme";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Schemes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Available Government Schemes</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Scheme Name</th>
    <th>Category</th>
    <th>Eligibility</th>
    <th>Benefits</th>
    <th>Official Link</th>
    <th>Required documets</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
    <td><?php echo $row['Id']; ?></td>
    <td><?php echo $row['scheme_name']; ?></td>
    <td><?php echo $row['category']; ?></td>
    <td><?php echo $row['eligiblity']; ?></td>
    <td><?php echo $row['benefits']; ?></td>
    <td>
        <a href="<?php echo $row['officiallink']; ?>" target="_blank">
        Visit Website
        </a>
    </td>
    <td>
        <?php echo nl2br($row['required_documents']); ?>
    </td>
</tr>

<?php
}
?>

</table>

</body>
</html>