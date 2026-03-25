<?php
if($_SESSION['ADMIN']==""){
	header("location:index.php");
	exit();
}
?>
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <!--<div class="pull-left image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p>Alexander Pierce</p>
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>-->
        <div>
        	<img src="images/logo.png" class="img-responsive" alt="Company Logo" style="width: 100px; margin: 0 auto;" />
        </div>
      </div>
      <ul class="sidebar-menu">
        <!--<li class="header">MAIN NAVIGATION</li>-->
        
        <li <?php if($nav == 'dashboard'){ ?> class="active" <?php } ?>>
          <a href="dashboard.php">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
          </a>
        </li>
        
        <li class="callout callout-danger" style="border-radius:0px; padding:6px 5px 6px 12px;">CMS</li>
        
        <li <?php if($nav == 'manageheaderslider' || $nav == 'addheaderslider'){ ?> class="active treeview" <?php } else { ?> class="treeview" <?php } ?>>
          <a href="#">
            <i class="fa fa-sliders"></i> <span>Sliders</span> <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li <?php if($nav == 'manageheaderslider'){ ?> class="active" <?php } ?>><a href="manageheaderslider.php"><i class="fa fa-circle-o"></i> Manage Slider</a></li>
            <li <?php if($nav == 'addheaderslider'){ ?> class="active" <?php } ?>><a href="addheaderslider.php"><i class="fa fa-circle-o"></i> Add Slider</a></li>
          </ul>
        </li>

        <li <?php if($nav == 'managecurriculum' || $nav == 'addcurriculum'){ ?> class="active treeview" <?php } else { ?> class="treeview" <?php } ?>>
          <a href="#">
            <i class="fa fa-image"></i> <span>Add Images</span> <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li <?php if($nav == 'managecurriculum'){ ?> class="active" <?php } ?>><a href="managecurriculum.php"><i class="fa fa-circle-o"></i> Manage Curriculum</a></li>
            <li <?php if($nav == 'addcurriculum'){ ?> class="active" <?php } ?>><a href="addcurriculum.php"><i class="fa fa-circle-o"></i> Add Curriculum</a></li>
          </ul>
        </li>
        
        
      <!--  <li <?php if($nav == 'managenotice' || $nav == 'addnotice'){ ?> class="active treeview" <?php } else { ?> class="treeview" <?php } ?>>
          <a href="#">
            <i class="fa fa-image"></i> <span>Notice</span> <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li <?php if($nav == 'managenotice'){ ?> class="active" <?php } ?>><a href="managenotice.php"><i class="fa fa-circle-o"></i> Manage Notice</a></li>
            <li <?php if($nav == 'addnotice'){ ?> class="active" <?php } ?>><a href="addnotice.php"><i class="fa fa-circle-o"></i> Add Notice</a></li>
          </ul>
        </li> -->
        
        <!-- <li <?php if($nav == 'managealbum' || $nav == 'addalbum'){ ?> class="active treeview" <?php } else { ?> class="treeview" <?php } ?>>
          <a href="#">
            <i class="fa fa-image"></i> <span>Album</span> <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li <?php if($nav == 'managealbum'){ ?> class="active" <?php } ?>><a href="managealbum.php"><i class="fa fa-circle-o"></i> Manage Album</a></li>
            <li <?php if($nav == 'addalbum'){ ?> class="active" <?php } ?>><a href="addalbum.php"><i class="fa fa-circle-o"></i> Add Album</a></li>
          </ul>
        </li> -->
       <!--  <li <?php if($nav == 'managegallery' || $nav == 'addgallery'){ ?> class="active treeview" <?php } else { ?> class="treeview" <?php } ?>>
          <a href="#">
            <i class="fa fa-file-image-o"></i> <span>Gallery</span> <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li <?php if($nav == 'managegallery'){ ?> class="active" <?php } ?>><a href="managegallery.php"><i class="fa fa-circle-o"></i> Manage Gallery</a></li>
            <li <?php if($nav == 'addgallery'){ ?> class="active" <?php } ?>><a href="addgallery.php"><i class="fa fa-circle-o"></i> Add Gallery</a></li>
          </ul>
        </li> -->
        
       <!--  <li <?php if($nav == 'managememories' || $nav == 'addmemories'){ ?> class="active treeview" <?php } else { ?> class="treeview" <?php } ?>>
          <a href="#">
            <i class="fa fa-file-image-o"></i> <span>Our Memories</span> <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li <?php if($nav == 'managememories'){ ?> class="active" <?php } ?>><a href="managememories.php"><i class="fa fa-circle-o"></i> Manage Memories</a></li>
            <li <?php if($nav == 'addmemories'){ ?> class="active" <?php } ?>><a href="addmemories.php"><i class="fa fa-circle-o"></i> Add Memories</a></li>
          </ul>
        </li> -->
        
      <!--   <li <?php if($nav == 'manageactivities' || $nav == 'addactivities'){ ?> class="active treeview" <?php } else { ?> class="treeview" <?php } ?>>
          <a href="#">
            <i class="fa fa-file-image-o"></i> <span>Co-Curricular Activities</span> <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li <?php if($nav == 'manageactivities'){ ?> class="active" <?php } ?>><a href="manageactivities.php"><i class="fa fa-circle-o"></i> Manage Activities</a></li>
            <li <?php if($nav == 'addactivities'){ ?> class="active" <?php } ?>><a href="addactivities.php"><i class="fa fa-circle-o"></i> Add Activities</a></li>
          </ul>
        </li>
         -->
        
       
        <!--  <li <?php if($nav == 'managequotes' || $nav == 'addquotes'){ ?> class="active treeview" <?php } else { ?> class="treeview" <?php } ?>>
          <a href="#">
            <i class="fa fa-image"></i> <span>Educational Quotes</span> <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li <?php if($nav == 'managequotes'){ ?> class="active" <?php } ?>><a href="managequotes.php"><i class="fa fa-circle-o"></i> Manage Quotes</a></li>
            <li <?php if($nav == 'addquotes'){ ?> class="active" <?php } ?>><a href="addquotes.php"><i class="fa fa-circle-o"></i> Add Quotes</a></li>
          </ul>
        </li>
         -->
        
        <!--<li <?php if($nav == 'managevideo' || $nav == 'addvideo'){ ?> class="active treeview" <?php } else { ?> class="treeview" <?php } ?>>
          <a href="#">
            <i class="fa fa-video-camera"></i> <span>Video</span> <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li <?php if($nav == 'managevideo'){ ?> class="active" <?php } ?>><a href="managevideo.php"><i class="fa fa-circle-o"></i> Manage Video</a></li>
            <li <?php if($nav == 'addvideo'){ ?> class="active" <?php } ?>><a href="addvideo.php"><i class="fa fa-circle-o"></i> Add Video</a></li>
          </ul>
        </li>
		 -->
        
        <li class="callout callout-danger" style="border-radius:0px; padding:6px 5px 6px 12px;">Enquiry</li>
        
        <li <?php if($nav == 'manageadmission' || $nav == 'addadmission'){ ?> class="active treeview" <?php } else { ?> class="treeview" <?php } ?>>
          <a href="#">
            <i class="fa fa-edit"></i> <span>Admission</span> <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li <?php if($nav == 'manageadmission'){ ?> class="active" <?php } ?>><a href="manageadmission.php"><i class="fa fa-circle-o"></i> Manage Admission</a></li>
            <li <?php if($nav == 'addadmission'){ ?> class="active" <?php } ?>><a href="addadmission.php"><i class="fa fa-circle-o"></i> Add Admission</a></li>
          </ul>
        </li>
        
        <li <?php if($nav == 'managecontactenquiry' || $nav == 'addcontactenquiry'){ ?> class="active treeview" <?php } else { ?> class="treeview" <?php } ?>>
          <a href="#">
            <i class="fa fa-edit"></i> <span>Contact</span> <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li <?php if($nav == 'managecontactenquiry'){ ?> class="active" <?php } ?>><a href="managecontactenquiry.php"><i class="fa fa-circle-o"></i> Manage Contact</a></li>
            <!--<li <?php if($nav == 'addcontactenquiry'){ ?> class="active" <?php } ?>><a href="addcontactenquiry.php"><i class="fa fa-circle-o"></i> Add Contact</a></li>-->
          </ul>
        </li>
        

        
        
        
        
        
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>