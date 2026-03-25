<?php
ob_start();
include("../configuration/function-include.php");

$nav = 'addmenu';

if(!empty($_REQUEST['DID'])){ $_REQUEST['DID'] = $_REQUEST['DID']; } else { $_REQUEST['DID'] = ''; }
if(!empty($_REQUEST['datafrmSubmit'])){ $_REQUEST['datafrmSubmit'] = $_REQUEST['datafrmSubmit']; } else { $_REQUEST['datafrmSubmit'] = ''; }

//Fetch Data From Database...............
$sql_select = "Select * from sh_menu where id = '".$_REQUEST['DID']."'";
$query_select = mysqli_query($conn, $sql_select);
$res_select = mysqli_fetch_array($query_select);


//Insert & Update Data in Database......
if($_REQUEST['datafrmSubmit'] == 'Submit'){
	
	if(!empty($_REQUEST['DID'])){
		
		$sql_update = "update sh_menu set parent_menu = '".$_REQUEST['parent_menu']."', name = '".$_REQUEST['name']."', tag = '".$_REQUEST['tag']."', link = '".$_REQUEST['link']."', page_id = '".$_REQUEST['page_id']."', update_date_time = '".date("Y-m-d h:i:sa")."', update_admin_user = 'admin' where id = '".$_REQUEST['DID']."'";
		$query_update = mysqli_query($conn, $sql_update);
		$_SESSION['msg'] = "Record updated successfully.";
		header("location:managemenu.php");
		
		
	} else {
		
		$sql_insert = "insert into sh_menu set parent_menu = '".$_REQUEST['parent_menu']."', name = '".$_REQUEST['name']."', tag = '".$_REQUEST['tag']."', link = '".$_REQUEST['link']."', page_id = '".$_REQUEST['page_id']."', update_date_time = '".date("Y-m-d h:i:sa")."', update_admin_user = 'admin', displayorder = '0', status = '1'";
		$query_insert = mysqli_query($conn, $sql_insert);
		$_SESSION['msg'] = "New record added successfully.";
		header("location:managemenu.php");

	}
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Add Menu :: <?php echo $websitedname;?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.5 -->
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
</head>
<body class="hold-transition skin-blue sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">

  <?php include("top-include.php");?>


  <!-- Left side column. contains the sidebar -->
  <?php include("left-include.php");?>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Menu
        <small>main menu</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Menu</a></li>
        <li class="active">Add Menu</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
    
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header">
                    <h3 class="box-title">Add Menu</h3>
                    <hr>
                </div>
                
                <form method="post" action="" name="datafrm" id="datafrm" enctype="multipart/form-data">
                <div class="box-body">
                    <div class="row">
                        <div class="col-lg-9">
                            <div class="form-group">
                                <label>Parent</label>
                                <select name="parent_menu" id="parent_menu" class="form-control input-lg">
                                	<option value="">(no parent)</option>
                                    <?php 
										$sql_menu = "Select * from sh_menu where status = 1";
										$query_menu = mysqli_query($conn, $sql_menu);
											while($res_menu = mysqli_fetch_array($query_menu)){
									?>
                                    <option value="<?php echo $res_menu['id'];?>" <?php if($res_menu['id'] == $res_select['parent_menu']){ ?> selected <?php } ?>><?php echo $res_menu['name'];?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Name</label>
                                <input class="form-control input-lg" type="text" name="name" id="name" value="<?php echo $res_select['name'];?>" />
                            </div>
                            
                            <div class="form-group">
                                <label>Tag Line</label>
                                <input class="form-control input-lg" type="text" name="tag" id="tag" value="<?php echo $res_select['tag'];?>" />
                            </div>
                            
                            <div class="form-group">
                                <label>Link</label>
                                <input class="form-control input-lg" type="text" name="link" id="link" value="<?php echo $res_select['link'];?>" />
                            </div>
                            
                            <div class="form-group">
                                <label><strong>OR</strong></label>
                            </div>
                            
                            <div class="form-group">
                                <label>Page</label>
                                <select name="page_id" id="page_id" class="form-control input-lg">
                                	<option value="">(no page)</option>
                                    <?php 
										$sql_page = "Select * from sh_page where status = 1";
										$query_page = mysqli_query($conn, $sql_page);
											while($res_page = mysqli_fetch_array($query_page)){
									?>
                                    <option value="<?php echo $res_page['id'];?>" <?php if($res_page['id'] == $res_select['page_id']){ ?> selected <?php } ?>><?php echo $res_page['name'];?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                            	<input type="submit" class="btn btn-block btn-primary btn-lg" style="width:140px;" name="datafrmSubmit" id="datafrmSubmit" value="Submit" />
                            </div>
                        </div>
                    </div>
                </div>
                </form>
                
            </div>
        </div>
    </div>
    
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <?php include("footer-include.php");?>
  

  <!-- Control Sidebar -->
  <?php include("sidebar-include.php");?>
  <!-- /.control-sidebar -->
  
</div>
<!-- ./wrapper -->

<!-- jQuery 2.2.0 -->
<script src="plugins/jQuery/jQuery-2.2.0.min.js"></script>
<!-- Bootstrap 3.3.5 -->
<script src="bootstrap/js/bootstrap.min.js"></script>
<!-- SlimScroll -->
<script src="plugins/slimScroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="plugins/fastclick/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/app.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- CK Editor -->
<script src="https://cdn.ckeditor.com/4.4.3/standard/ckeditor.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<script>
  $(function () {
    // Replace the <textarea id="editor1"> with a CKEditor
    // instance, using default configuration.
    CKEDITOR.replace('editor1');
    //bootstrap WYSIHTML5 - text editor
    $(".textarea").wysihtml5();
  });
</script>
</body>
</html>
