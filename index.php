<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passwords for 1czk each</title>
    <link rel = "stylesheet" href = "style.css">
</head>
<body>

<?php
    $pripojeni = new mysqli(
    "localhost",
    "root",
    "",
    "blob"
);
$v = $pripojeni->query("select * from user");
echo("<table>");
echo("<tr>");
echo("<th>");
echo "Names";
echo("</th>");
echo("<th>");
echo "Passwords";
echo("</th>");
echo("</tr>");
while($pole = $v->fetch_assoc()){
    echo("<tr>");
    echo("<td>");

    echo "<h1>";
    echo $pole['name'];
    echo " </h1>";

    echo("</td>");
    echo("<td>");

    echo "<h1>";
    echo $pole['password'];
    echo " </h1>";

    echo("</td>");
    echo("</tr>");
};
echo("</table>");

?>
</body>
</html>