<?php 
	include_once('../model/database.php');
	if(isset($_GET['view'])){
		$view=$_GET['view'];
		switch ($view) {
			case 'themncc':
					 include_once('them.php');	
				break;
			case 'suancc':
					include_once('sua.php');
				break;
		
			case 'xoancc':
					$mancc=$_GET['mancc'];
					header('location:xuly.php?xoa=1&mancc='.$mancc);
				break;
			default:
					include_once('them.php');
				break;
		}
	}
	

?>