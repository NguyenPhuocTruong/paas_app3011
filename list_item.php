<?php require_once("mysqlConnect.php") ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xem hàng</title>
</head>
<body>
    <table>
        <tr>
            <th>ID</th>
            <th>Mã hàng</th>
            <th>Tên hàng</th>
            <th>Giá</th>
            <th>Đơn vị</th>
        </tr>
        <?php 
            $result = $mysqli->query("select * from b2305616_item");
            if ($result->num_rows > 0){
                while ($row = $result->fetch_assoc()){
                    $id = $row['id'];
                    $item_code = $row['item_code'];
                    $item_name = $row['name'];
                    $item_price = $row['price'];
                    $item_unit = $row['unit'];
                    echo "<tr><td>$id</td><td>$item_code</td><td>$item_name</td><td>$item_price</td><td>$item_unit</td></tr>";
                }
            } else echo "Lỗi khi truy xuất cơ sở dữ liệu: " . $mysqli->error;
        ?>
    </table>
    <a href="index.php">Quay về trang chủ</a>
</body>
</html>