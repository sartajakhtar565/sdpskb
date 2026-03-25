<?php
ob_start();
include("configuration/function-include.php"); $nav="holidays"; include('header.php'); ?>

 <!-- Content -->
    <div class="page-content">
		<!-- inner page banner -->
        <div class="dlab-bnr-inr overlay-black-dark" style="background-image:url(images/banner/bnr1.jpg);">
            <div class="container">
                <div class="dlab-bnr-inr-entry">
                    <h1 class="text-white">Achievements</h1>
					<!-- Breadcrumb row -->
					<div class="breadcrumb-row">
						<ul class="list-inline">
							<li><a href="./"><i class="fa fa-home"></i></a></li>
							<li>Home</li>
							<li>More in Beyond Curriculum</li>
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
				        	    <div class="section-head" style="text-align: center;width: 100%;">
        								<h2 class="title text-secondry">Achievements</h2>
        									    
    							
        					
						<div class=" col-md-12 m-b15 " id="lightgallery">
							<ul id="masonry" class="dlab-gallery-listing gallery-grid-4 gallery">
							    <?php
					$i = 0;
					
                        $sql_select = "SELECT * FROM `sh_curriculum` where type='Achievements' && status=1 ";
                        $query_select = mysqli_query($conn, $sql_select);
						while($res_select = mysqli_fetch_array($query_select)){
							$i++;
				?>
								<li class="web design card-container col-lg-4 col-md-6 col-sm-6 wow zoomIn" data-wow-delay="0.2s">
									<div class="dlab-box frame-box m-b30">
										<div class="dlab-thum dlab-img-overlay1 "> 
											<a href="javascript:void(0);">
												<img src="./upload/curriculum/<?php echo $res_select['img'];?>" alt="<?php echo $res_select['title'];?>">
											</a>
											<div class="overlay-bx">
												<div class="overlay-icon"> 
													<span data-exthumbimage="./upload/curriculum/<?php echo $res_select['img'];?>" data-src="./upload/curriculum/<?php echo $res_select['img'];?>" class="check-km" title="<?php echo $res_select['title'];?>">
														<span style="color: #fff;"><?php echo $res_select['title'];?></span>
													</span>
												</div>
											</div>
										</div>
									</div>
								</li>
								<?php } ?>
							</ul>
						
					</div>
    						</div>
						</div>
						</div>
						<div class="col-md-4 ">
                                <div class="sidebar  d-none d-md-block d-sm-none">
                                     <div class="widget widget-sublinks ">
                                        <h2>More in Beyond Curriculum</h2>
                                        <ul class="sidebar-sublinks">
                                            <li><a href="club-zone.php"><i class="fa fa-angle-right"></i>Club Zone</a></li>
                                            <li><a href="celebrations.php"><i class="fa fa-angle-right"></i>Celebrations</a></li>
                                            <li><a href="events.php"><i class="fa fa-angle-right"></i>Events</a></li>
                                            <li><a href="achievements.php"   class="active"><i class="fa fa-angle-right"></i>Achievements</a></li>
                                            <li><a href="holidays.php"><i class="fa fa-angle-right"></i>List of Holidays</a></li>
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