<?php require_once("mysqlConnect.php") ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm hàng</title>
</head>
<body>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
        <label for="item_code">Mã hàng: </label> <input type="text" name="item_code" required><br>
        <label for="item_name">Tên hàng: </label> <input type="text" name="item_name" required><br>
        <label for="item_price">Giá: </label> <input type="number" name="item_price" required><br>
        <label for="item_unit">Đơn vị: </label> <input type="text" name="item_unit" required><br>
        <input type="submit" name="submit">
    </form>
    <a href="index.php">Quay về trang chủ</a>
</body>
</html>

<?php 
    // xử lý dữ liệu đầu vào
    function test_user_input(string $data):string {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if (isset($_POST['submit'])){
        $item_code = test_user_input($_POST['item_code']);
        $item_name = test_user_input($_POST['item_name']);
        $item_price = test_user_input($_POST['item_price']);
        $item_unit = test_user_input($_POST['item_unit']);

        // kiểm tra mã hàng đã tồn tại chưa
        $stmt = $mysqli->prepare("select * from b2305616_item where item_code = ?");
        $stmt->bind_param("s", $item_code);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) echo "Mã hàng đã tồn tại";
        else {
            // Nếu chưa tồn tại thì thêm vào csdl
            $stmt = $mysqli->prepare("insert into b2305616_item(item_code, name, price, unit) values (?, ?, ?, ?)");
            $stmt->bind_param("ssis", $item_code, $item_name, $item_price, $item_unit);
            if ($stmt->execute()) echo "<br>Đã thêm thành công (mã hàng $item_code)";
            else echo "Thêm hàng thất bại. Lỗi " . $stmt->error;
        }
    }
?>