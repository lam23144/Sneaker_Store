
<?php
include_once('../../model/database.php');
	// Thêm
	if(isset($_GET['themncc'])){
		$tenncc=$_GET['tenncc'];
		$sql="insert into nhacc(TenNCC) values(N'$tenncc')";
		$rs=mysqli_query($conn,$sql);
		if(isset($rs)){
			header('location:../index.php?action=ncc&view=themncc&thongbao=them');
		}else{
			header('location:../index.php?action=ncc&view=themncc&thongbao=loi');
		}
	}
	//----------------------------------------
	//Cập nhập
	if(isset($_GET['suancc'])){
		$mancc=$_GET['mancc'];
		$tenncc=$_GET['tenncc'];
		$sql="UPDATE `nhacc` SET `TenNCC`= N'$tenncc' where MaNCC=$mancc";
		$rs=mysqli_query($conn,$sql);
		if(isset($rs)){
			header('location:../index.php?action=ncc&view=themncc&thongbao=sua');
		}else{
			header('location:../index.php?action=ncc&view=themncc&thongbao=loi');
		}
	}

//xóa
if(isset($_GET['xoa'])){
		$mancc=$_GET['mancc'];
		$sql="delete  from nhacc where MaNCC='$mancc'";
		$rs=mysqli_query($conn,$sql);
		if(isset($rs)){
			header('location:../index.php?action=ncc&view=themncc&thongbao=xoa');
		}else{
			echo"Không thể xóa !";
			header('location:../index.php?action=ncc&view=themncc&thongbao=loi');
		}
	}