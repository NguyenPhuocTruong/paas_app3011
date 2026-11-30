<?php require_once("mysqlConnect.php") ?>

<?php 
    // kiểm tra bảng đã tồn tại chưa
    if ($mysqli->query("select 1 from b2305616_item limit 1") !== false) echo "<h2>Bảng đã tồn tại</h2>";
    else {
        if ($mysqli->query("
            create table b2305616_item (
                id int auto_increment primary_key,
                item_code varchar(100) not null,
                name varchar(200) not null,
                price int not null,
                unit varchar(100)
            );
        ") !== false) echo "<h2>Tạo bảng thành công</h2>";
        else echo "<h2>Lỗi tạo bảng " . $mysqli->error . "</h2>";
    }
?>