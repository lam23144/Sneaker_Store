<?php 
function checkExistingUser($email) {
    // Thực hiện truy vấn để kiểm tra xem email đã tồn tại trong cơ sở dữ liệu hay chưa
    global $conn;
    $sql = "SELECT * FROM khachhang WHERE Email = '$email'";
    $result = mysqli_query($conn, $sql);
    return mysqli_num_rows($result) > 0; // Trả về true nếu có người dùng tồn tại với email này, ngược lại trả về false
}
$error_message = "";
if(isset($_GET['view'])){
    $view=$_GET['view'];
        switch ($view) {
            case 'login':
                header('location:view/login.php'); 
                break;
             case 'sign-up':
                include('view/sign-up.php'); 
                break;
                case 'sign_up':
                    // Lấy dữ liệu từ biểu mẫu đăng ký
                    $name = $_POST['name'];
                    $email = $_POST['email'];
                    $sdt = $_POST['sdt'];
                    $address = $_POST['address'];
                    $password = $_POST['password'];
                
                    // Kiểm tra xem các trường dữ liệu đã được điền đầy đủ không
                    if (empty($name)) {
                        $error_message = "Họ Tên không được trống";
                        include('view/sign-up.php');
                        break;
                    }

                if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
                $error_message = "Họ tên không được chứa kí tự đặc biệt hoặc số.";
        include('view/sign-up.php');
        break;
    }
    if (empty($email)) {
        $error_message = "Email không được trống";
        include('view/sign-up.php');
        break;
    }
// Kiểm tra tính hợp lệ của email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error_message = "Địa chỉ email không hợp lệ.";
    include('view/sign-up.php');
    break;
}

// Kiểm tra tính duy nhất của email trong cơ sở dữ liệu
$existingUser = checkExistingUser($email);
if ($existingUser) {
    $error_message = "Email đã tồn tại trong hệ thống.";
    include('view/sign-up.php');
    break;
}

if (empty($sdt)) {
    $error_message = "Số điện thoại không được trống";
    include('view/sign-up.php');
    break;
}
    if (strlen($sdt) < 10 || !preg_match("/^\d{10,}$/", $sdt)) {
        $error_message = "Số điện thoại phải có ít nhất 10 số.";
        include('view/sign-up.php');
        break;
    }
    if (empty($address)) {
        $error_message = "Địa chỉ không được trống";
        include('view/sign-up.php');
        break;
    }
    if (empty($password)) {
        $error_message = "Password không được trống";
        include('view/sign-up.php');
        break;
    }

    if (strlen($password) < 3) {
        $error_message = "Mật khẩu phải có ít nhất 3 kí tự.";
        include('view/sign-up.php');
        break;
    }
                    $newUser = newUser($name, $email, $sdt, $address, $password);
                    if ($newUser) {
                        echo "Đăng ký thành công!";
                        header('Refresh: 2; URL=view/login.php');
                        break;
                    } else {

                        $error_message = "Đã xảy ra lỗi khi đăng ký.";
                        include('view/sign-up.php');
                        break;
                    }
                
            case 'logout':
                if(isset($_SESSION['laclac_khachang'])){
                    unset($_SESSION['laclac_khachang']);
                    header('location:view/login.php'); 
                }
                break;    
            case 'user':
                include('view/user.php'); 
                break;
            case 'contact':
                include('view/contact.php'); 
                break;
            case 'about':
                include('view/about.php'); 
                break;    
            case 'home':
                include('view/home.php');
                break;
            case 'products':
                include('view/products.php');
                break;
            case 'products-category':
                include('view/products-category.php');
                break;
            case 'products-search':
                    include('view/products-category.php');
                    break;  
            case 'product-brand':
                include('view/product-brand.php');
                break;
            case 'product-detail':
                include('view/product-detail.php');
                break;
            case 'addtocart':
                include('model/cart.php');
                break;
            case 'order':
                include('model/cart.php');
                break;       
            case 'order-complete':
                include('view/order-complete.php');
                break; 
            case 'cart':
                include('view/cart.php');
                break;
                case 'thanhtoan2':
                    include('view/checkout.php');
                    break;        
            case 'addtoreview':
                if(isset($_SESSION['laclac_khachang'])){
                    $kh=$_SESSION['laclac_khachang'];
                    print_r($_SESSION['laclac_khachang']) ;
                    $nd=$_POST['noidung'];
                    $masp=$_POST['masp'];
                    $addtoreview=product_addtoreview($masp,$kh['MaKH'],$nd);   
                    if ($addtoreview) {
                        header('location:?view=product-detail&id='.$masp);
                    }               
                }else{
                        header('Location:view/login.php');   
                        break;
                }                 

            case 'timkiem':
                    if(isset($_POST['btsearch'])){include('view/main/timkiem.php');}
                    break;

            default:
                    include('view/home.php');   
                   
                    break;
        }
}
else {
    include('view/home.php');
}

?>