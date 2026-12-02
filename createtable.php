<?php require_once("mysqlConnect.php") ?>

<?php 
    // kiểm tra bảng đã tồn tại chưa
    if ($mysqli->query("show tables like 'b2305616_item'")->num_rows == 1) echo "<h2>Bảng đã tồn tại</h2>";
    else {
        $sql = "CREATE table paas_test_db.b2305616_item (
                    id int auto_increment primary key, 
                    item_code varchar(100) not null unique, 
                    name varchar(200) not null, 
                    price int not null, 
                    unit varchar(100)
                );";
        if ($mysqli->query($sql) !== false) echo "<h2>Tạo bảng thành công</h2>";
        else echo "<h2>Lỗi khi tạo bảng " . $mysqli->error . "</h2>";
    }
    echo "<a href='index.php'>Quay về trang chủ</a>";
?>