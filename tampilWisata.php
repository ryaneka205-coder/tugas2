<?php
function curl($url){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    curl_close($ch);
    return $output;
}

// alamat localhost untuk file getWisata.php, ambil hasil export JSON
$send = curl("http://localhost/json/getWisata.php");
// mengubah JSON menjadi array
$data = json_decode($send, TRUE);

?>

<!DOCTYPE html>
<html>
<body>
    <table border="1" cellspacing="0">
        <tr>
            <th>Kota</th>
            <th>Landmark</th>
            <th>Tarif</th>
        </tr>
        <?php
        foreach($data as $row){
                echo "<tr>";
                echo "<td>{$row['kota']}</td>";
                echo "<td>{$row['landmark']}</td>";
                echo "<td>{$row['tarif']}</td>";
                echo "</tr>";
            }
        ?>
    </table>
</body>
</html>