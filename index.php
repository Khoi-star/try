<?php
// PHẦN LOGIC PHP (Đặt ở đầu file)
$title = "Proxy Control Panel";
$ip_server = "1.2.3.4"; // Đây là biến bạn có thể thay đổi
$port_server = "8080";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <style>
        body { font-family: sans-serif; background: #121212; color: #fff; padding: 20px; }
        .box { border: 1px solid #444; padding: 20px; border-radius: 10px; width: 300px; }
        .data { color: #00d4ff; font-weight: bold; }
    </style>
</head>
<body>

<div class="box">
    <h2><?php echo $title; ?></h2>
    
    <p>Địa chỉ IP: <span class="data"><?php echo $ip_server; ?></span></p>
    <p>Cổng (Port): <span class="data"><?php echo $port_server; ?></span></p>
    
    <button onclick="window.location.reload()">Cập nhật thông tin</button>
</div>

</body>
</html>
