<?php 
    $mancc=$_GET['mancc'];
    $sql_sua="SELECT * FROM `nhacc` WHERE MaNCC='$mancc'";
    $rs_sua=mysqli_query($conn,$sql_sua);
    $kq_sua=mysqli_fetch_array($rs_sua)?>
  <form class="form-row " method="GET" action="ncc/xuly.php" enctype="multipart/form-data">
	 <div class="form-group col-sm-4"></div><input hidden name="mancc" value="<?php echo $kq_sua['MaNCC'];?>">
    <div class="form-group col-sm-3"><label class="m-auto" for="">Tên Thương Hiệu</label>
    	<input type="text" class="form-control" name="tenncc" autofocus value="<?php echo $kq_sua['TenNCC'];?>"></div>
    <div class="form-group col-sm-5"></div> <div class="form-group col-sm-4"></div>
    <div class="form-group col-sm-3"><label for="masv1">&emsp;</label><input type="submit" class="form-control badge-info" name="suancc" value="Cập Nhật"></div>
    <hr>	
 </form><hr class=" badge-danger">
