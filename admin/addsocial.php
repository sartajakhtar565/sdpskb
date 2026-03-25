<?php
ob_start();
include("../configuration/function-include.php");

$nav = 'addsocial';

if(!empty($_REQUEST['DID'])){ $_REQUEST['DID'] = $_REQUEST['DID']; } else { $_REQUEST['DID'] = ''; }
if(!empty($_REQUEST['datafrmSubmit'])){ $_REQUEST['datafrmSubmit'] = $_REQUEST['datafrmSubmit']; } else { $_REQUEST['datafrmSubmit'] = ''; }

//Fetch Data From Database...............
$sql_select = "Select * from sh_social_link where id = '".$_REQUEST['DID']."'";
$query_select = mysqli_query($conn, $sql_select);
$res_select = mysqli_fetch_array($query_select);


//Insert & Update Data in Database......
if($_REQUEST['datafrmSubmit'] == 'Submit'){
	
	if(!empty($_REQUEST['DID'])){
		
		$sql_update = "update sh_social_link set facebook = '".$_REQUEST['facebook']."', googleplus = '".$_REQUEST['googleplus']."', instagram = '".$_REQUEST['instagram']."', linkedin = '".$_REQUEST['linkedin']."', pinterest = '".$_REQUEST['pinterest']."', tumblr = '".$_REQUEST['tumblr']."', twitter = '".$_REQUEST['twitter']."', youtube = '".$_REQUEST['youtube']."', update_date_time = '".date("Y-m-d h:i:sa")."', update_admin_user = 'admin' where id = '".$_REQUEST['DID']."'";
		$query_update = mysqli_query($conn, $sql_update);
		$_SESSION['msg'] = "Record updated successfully.";
		header("location:managesocial.php");
		
		
	} else {
		
		$sql_insert = "insert into sh_social_link set facebook = '".$_REQUEST['facebook']."', googleplus = '".$_REQUEST['googleplus']."', instagram = '".$_REQUEST['instagram']."', linkedin = '".$_REQUEST['linkedin']."', pinterest = '".$_REQUEST['pinterest']."', tumblr = '".$_REQUEST['tumblr']."', twitter = '".$_REQUEST['twitter']."', youtube = '".$_REQUEST['youtube']."', update_date_time = '".date("Y-m-d h:i:sa")."', update_admin_user = 'admin', status = '1'";
		$query_insert = mysqli_query($conn, $sql_insert);
		$_SESSION['msg'] = "New record added successfully.";
		header("location:managesocial.php");

	}
}

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Add Social Media :: <?php echo $websitedname;?></title>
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
<div class="wrapper">

  <?php include("top-include.php");?>
  
  <!-- Left side column. contains the logo and sidebar -->
  <?php include("left-include.php");?>
  

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Social
        <small>social media link</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Social</a></li>
        <li class="active">Add Social</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
    
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header">
                    <h3 class="box-title">Add Social</h3>
                    <hr>
                </div>
                
                <form method="post" action="" name="datafrm" id="datafrm" enctype="multipart/form-data">
                <div class="box-body">
                    <div class="row">
                        <div class="col-lg-9">
                        	
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-facebook"></i></span>
                                    <input type="text" class="form-control input-lg" placeholder="Facebook Link" name="facebook" id="facebook" value="<?php echo $res_select['facebook'];?>" />
                                  </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-google-plus"></i></span>
                                    <input type="text" class="form-control input-lg" placeholder="Google+ Link" name="googleplus" id="googleplus" value="<?php echo $res_select['googleplus'];?>" />
                                  </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-instagram"></i></span>
                                    <input type="text" class="form-control input-lg" placeholder="Instagram Link" name="instagram" id="instagram" value="<?php echo $res_select['instagram'];?>" />
                                  </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-linkedin"></i></span>
                                    <input type="text" class="form-control input-lg" placeholder="Linkedin Link" name="linkedin" id="linkedin" value="<?php echo $res_select['linkedin'];?>" />
                                  </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-pinterest-p"></i></span>
                                    <input type="text" class="form-control input-lg" placeholder="Pinterest Link" name="pinterest" id="pinterest" value="<?php echo $res_select['pinterest'];?>" />
                                  </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-tumblr"></i></span>
                                    <input type="text" class="form-control input-lg" placeholder="Tumblr Link" name="tumblr" id="tumblr" value="<?php echo $res_select['tumblr'];?>" />
                                  </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-twitter"></i></span>
                                    <input type="text" class="form-control input-lg" placeholder="Twitter Link" name="twitter" id="twitter" value="<?php echo $res_select['twitter'];?>" />
                                  </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-youtube"></i></span>
                                    <input type="text" class="form-control input-lg" placeholder="Youtube Link" name="youtube" id="youtube" value="<?php echo $res_select['youtube'];?>" />
                                  </div>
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
	CKEDITOR.replace('editor2');
    //bootstrap WYSIHTML5 - text editor
    $(".textarea").wysihtml5();
  });
</script>
</body>
</html>
