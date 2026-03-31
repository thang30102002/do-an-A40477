

<head>
    <link rel="stylesheet" href="public/assets/clients/css/style.css">
</head>
<body>
    <?php  include_once "app/controllers/LoginController.php";?>
  
    <nav class="navbar navbar-expand-lg navbar-light width-80">
    <div class="container-fluid">
    
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Booking.com</a>
            </li>
            <li class="nav-item nav-item-hover">
            <a class="nav-link" href="#">Khuyến mại</a>
            </li>
            <li class="nav-item nav-item-hover">
            <a class="nav-link" href="#">Hỗ trợ</a>
            </li>
            <li class="nav-item">
            <a class="nav-link nav-item-hover" href="#">Hợp tác với chúng tôi</a>
            </li>
            
        </ul>
        <div class="right">
            <?php 
                // Kiểm tra nếu người dùng đã đăng nhập, hiển thị tên người dùng
                if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true){
                    echo "<p class='username'>".$_SESSION['username']."</p>";
                    echo ' <button class="btn btn-outline-success" onclick="logout()" type="submit">Đăng xuất</button>';}
                    else {
                        echo '<button class="btn-login btn btn-outline-success" id="show-login-form" type="submit" >Đăng nhập</button>
                        <button class="btn btn-outline-success" type="submit">Đăng ký</button>';
                    }
            ?>
            
        </div>
        </div>
    </div>
    </nav>

    <script>
        document.getElementById('show-login-form').addEventListener('click', function() {
            document.getElementById('login').style.display = 'block';
        });

        function logout() {
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    // Sau khi đăng xuất thành công, chuyển hướng đến trang đăng nhập
                    window.location.href = "index.php";
                }
            };
            xhttp.open("GET", "app/controllers/Logout.php", true);
            xhttp.send();
        }
    </script>
</body>
