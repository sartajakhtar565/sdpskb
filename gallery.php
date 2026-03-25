<?php
ob_start();
include("configuration/function-include.php"); $nav="gallery"; include('header.php'); ?>

 <!-- Content -->
    <div class="page-content">
		<!-- inner page banner -->
        <div class="dlab-bnr-inr overlay-black-dark" style="background-image:url(images/banner/bnr1.jpg);">
            <div class="container">
                <div class="dlab-bnr-inr-entry">
                    <h1 class="text-white">Gallery</h1>
					<!-- Breadcrumb row -->
					<div class="breadcrumb-row">
						<ul class="list-inline">
							<li><a href="index.php"><i class="fa fa-home"></i></a></li>
							<li>Home</li>
							<li>Gallery</li>
						</ul>
					</div>
					<!-- Breadcrumb row END -->
                </div>
            </div>
        </div>
        <!-- inner page banner END -->
		<!-- inner page banner END -->
        <div class="content-block">
			<div class="section-full content-inner bg-gray">
				<div class="container">
					<div class="section-head text-center">
						<h2 class="title text-secondry">Gallery of our School</h2>
						<!--<p class="ext">We provide three classes with nine to twenty children each aged twelve months to six years of age.</p>-->
					</div>
					<div class="row">
						<div class="clearfix col-md-12 p-lr0">
							<ul id="masonry" class="dlab-gallery-listing gallery-grid-4 gallery">
							    <?php
					$i = 0;
					$sql_select = "Select * from sh_album order by displayorder asc";
					$query_select = mysqli_query($conn, $sql_select);
						while($res_select = mysqli_fetch_array($query_select)){
							$i++;
				?>
								<li class="web design card-container col-lg-4 col-md-6 col-sm-6 wow zoomIn" data-wow-delay="0.2s">
									<div class="dlab-box frame-box m-b30">
										<div class="set-box fac-2" style="background-image: url(./upload/album/<?php echo $res_select['img'];?>)">
                                            <a class="tab-over" href="album.php?album=<?php echo urlencode($res_select['title']);?>"><span><?php echo $res_select['title'];?></span></a>
                                        </div>
									</div>
								</li>
								<?php } ?>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
    </div>
    <!-- Content END-->
	

<?php include('footer.php'); ?>