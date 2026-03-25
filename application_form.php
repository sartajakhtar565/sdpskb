<?php
ob_start();
include("configuration/function-include.php");

$nav = 'admission';

if(!empty($_REQUEST['DID'])){ $_REQUEST['DID'] = $_REQUEST['DID']; } else { $_REQUEST['DID'] = ''; }
if(!empty($_REQUEST['datafrmSubmit'])){ $_REQUEST['datafrmSubmit'] = $_REQUEST['datafrmSubmit']; } else { $_REQUEST['datafrmSubmit'] = ''; }


//Insert & Update Data in Database......
if($_REQUEST['datafrmSubmit'] == 'Submit'){
	
	    $name=mysqli_real_escape_string($conn,$_REQUEST['name']);
    	 $class=mysqli_real_escape_string($conn,$_REQUEST['class']);
    	 $pre_class=mysqli_real_escape_string($conn,$_REQUEST['pre_class']);
    	 $dob=mysqli_real_escape_string($conn,$_REQUEST['dob']);
    	 $word_dob=mysqli_real_escape_string($conn,$_REQUEST['word_dob']);
    	 $fath_name=mysqli_real_escape_string($conn,$_REQUEST['fath_name']);
    	 $fath_phone=mysqli_real_escape_string($conn,$_REQUEST['fath_phone']);
    	 $fath_occ=mysqli_real_escape_string($conn,$_REQUEST['fath_occ']);
    	 $moth_name=mysqli_real_escape_string($conn,$_REQUEST['moth_name']);
    	 $moth_phone=mysqli_real_escape_string($conn,$_REQUEST['moth_phone']);
	     $moth_occ=mysqli_real_escape_string($conn,$_REQUEST['moth_occ']);
    	 $address=mysqli_real_escape_string($conn,$_REQUEST['address']);
    	 $email=mysqli_real_escape_string($conn,$_REQUEST['email']);
		
	   
	    $sql_insert = "insert into sh_admission set name = '".$name."',class = '".$class."',pre_class = '".$pre_class."',dob = '".$dob."',word_dob = '".$word_dob."',fath_name = '".$fath_name."',fath_occ = '".$fath_occ."',fath_phone = '".$fath_phone."', moth_name = '".$moth_name."',moth_phone = '".$moth_phone."',moth_occ = '".$moth_occ."',address = '".$address."',email = '".$email."',  created = '".date("Y-m-d h:i:sa")."', status = '1'";
		$query_insert = mysqli_query($conn, $sql_insert);
		$_SESSION['msg'] = "Application Form Submitted Successfully.";
		header("location: $_SERVER[HTTP_REFERER]");

	
}
include('header.php'); ?>

 <!-- Content -->
    <div class="page-content">
		<!-- inner page banner -->
        <div class="dlab-bnr-inr overlay-black-dark" style="background-image:url(images/banner/bnr1.jpg);">
            <div class="container">
                <div class="dlab-bnr-inr-entry">
                    <h1 class="text-white">Application Form</h1>
					<!-- Breadcrumb row -->
					<div class="breadcrumb-row">
						<ul class="list-inline">
							<li><a href="index.php"><i class="fa fa-home"></i></a></li>
							<li>Home</li>
							<li>About Us</li>
						</ul>
					</div>
					<!-- Breadcrumb row END -->
                </div>
            </div>
        </div>
        <!-- inner page banner END -->
		<!-- inner page banner END -->
        <div class="content-block">
			<div class="section-full bg-white content-inner-2 about-area">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 m-b15">
                            
				        	<div class="row">
				        	    <div style="margin:0 auto;">
        								<h4 class="text-secondry text-center heading">S.D.PUBLIC SCHOOL(Recognised)</h4>
                                        <h6 class="text-secondry text-center">20,Beadon Pura, Karol Bagh , N.D-5</h6>
                                        <h6 class="text-secondry text-center">ADMISSION FORM</h6>
                                        <h6 class="text-secondry text-center">SESSION 2021- 22</h6>
        									    
        							</div>
				        	    <div class="col-md-12 mt-3">
				        	        <?php 
			  	if(!empty($_SESSION['msg'])){ 
					echo '<p style="color:#11b200;">'.$_SESSION['msg'].'</p>';
				} unset($_SESSION['msg']);
			  ?>
        						        <form name="admission_form" method="post" action=''>
                                          <div class="form-group row">
                                            <label for="name" class="col-sm-4 col-form-label">Name of the student :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" required>
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="class" class="col-sm-4 col-form-label">Class in which admission is sought :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="class" name="class" placeholder="Enter Class" required>
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="pre_class" class="col-sm-4 col-form-label">Previous Class Studied :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="pre_class" name="pre_class" placeholder="Enter Previous Class">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="dob" class="col-sm-4 col-form-label">Date of Birth :- <br>(In figures)</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="dob" name="dob" placeholder="Enter Date of Birth" required>
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="word_dob" class="col-sm-4 col-form-label">Date of Birth :- <br>(in words )</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="word_dob" name="word_dob" placeholder="Enter Date of Birth">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="fath_name" class="col-sm-4 col-form-label">Father’s Name :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="fath_name" required name="fath_name" placeholder="Enter Father’s Name">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="fath_phone" class="col-sm-4 col-form-label">Phone No :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="fath_phone" required name="fath_phone" placeholder="Enter Phone No">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="fath_occ" class="col-sm-4 col-form-label">Occupation :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="fath_occ" required name="fath_occ" placeholder="Enter Occupation">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="moth_name" class="col-sm-4 col-form-label">Mother’s Name :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="moth_name" name="moth_name" placeholder="Enter Mother’s Name">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="moth_phone" class="col-sm-4 col-form-label">Phone No :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="moth_phone" name="moth_phone" placeholder="Enter Phone No">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="moth_occ" class="col-sm-4 col-form-label">Occupation :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="moth_occ" name="moth_occ" placeholder="Enter Occupation">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="address" class="col-sm-4 col-form-label">Residential Address :-</label>
                                            <div class="col-sm-8">
                                              <textarea class="form-control" col="3" row="80" name="address" placeholder="Enter Address"></textarea>
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="inputEmail3" class="col-sm-4 col-form-label">Email  (if any)</label>
                                            <div class="col-sm-8">
                                              <input type="email" class="form-control" id="inputEmail3" name="email" placeholder="Email">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <div class="col-sm-12 ">
                                                <input type="submit" class="pull-right btn btn-primary" name="datafrmSubmit" id="datafrmSubmit" value="Submit" />
                                            </div>
                                          </div>
                                        </form>
        						</div>
    							<div class="col-md-12">
    							    <h6>Documents required at the time of admission:-</h6>
    							    <ol>
    							        <li>Birth Certificate of the child</li>
                                        <li>Aadhar card of child and parents</li>
                                        <li>Residence Proof</li>
                                        <li>Two photographs of the child</li>
                                        <li>One photograph of mother & father.</li>
    							    </ul>
    							</div>
        						
    						</div>
						</div>
						<div class="col-md-4 ">
                                <div class="sidebar  d-none d-md-block d-sm-none">
                                     <div class="widget widget-sublinks ">
                                        <h2>Administration</h2>
                                        <ul class="sidebar-sublinks">
                                            <li><a href="management_members.php"><i class="fa fa-angle-right"></i>Management Members</a></li>
                                            <li><a href="staff_members.php"><i class="fa fa-angle-right"></i>Staff Members</a></li>
                                            <li><a href="enrollment.php"><i class="fa fa-angle-right"></i>Enrollment</a></li>
                                            <li><a href="admission.php"  class="active"><i class="fa fa-angle-right"></i>Admision</a></li>
                                            <li><a href="#"><i class="fa fa-angle-right"></i>Facilities</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
					</div>
				</div>
            </div>
		</div>
    </div>
    <!-- Content END-->

<?php include('footer.php'); ?>