<?php
ob_start();
include("./configuration/function-include.php");
$nav="home"; include('header.php'); ?>
 <!-- Content -->
    <div class="page-content">
		<!-- inner page banner -->
        <div class="dlab-bnr-inr overlay-black-dark" style="background-image:url(images/banner/bnr1.jpg);">
            <div class="container">
                <div class="dlab-bnr-inr-entry">
                    <h1 class="text-white">Circulars</h1>
					<!-- Breadcrumb row -->
					<div class="breadcrumb-row">
						<ul class="list-inline">
							<li><a href="./"><i class="fa fa-home"></i></a></li>
							<li>Home</li>
							<li>Circulars</li>
						</ul>
					</div>
					<!-- Breadcrumb row END -->
                </div>
            </div>
        </div>
        <!-- inner page banner END -->
        <div class="content-block">
			<div class="section-full bg-gray content-inner">
                <div class="container">
					<div class="row">
					      <?php
					$i = 0;
					$sql_event = "Select * from sh_notice where status=1";
					$query_event = mysqli_query($conn, $sql_event);
						while($res_event = mysqli_fetch_array($query_event)){
							$i++; ?>
						<div class="col-lg-6 col-md-6 col-sm-12 mb-5">
							<div class="event-box" style="overflow:visible;">
								
								<div class="event-info">
									<div class="dlab-post-title">
                                        <h3 class="post-title"><a class="iframe-popup" href="./upload/notice/<?php  echo $res_event['img']; ?>"><?php  echo $res_event['title']; ?></a></h3>
                                    </div>
                                    <div class="event-meta">
										<ul>
											<li class="post-date"><strong><?php $time=strtotime($res_event['event_date']);

echo $year=date("d",$time);   ?></strong><span><?php echo $month=date("M ",$time); ?></span></li>
											
										</ul>
									</div>
                                    <div class="dlab-post-text">
                                       <p><?php  echo $res_event['shot_description']; ?></p>
                                    </div>
								</div>
							</div>
						</div>
						<?php } ?>
						
					<!--<div class="row">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<div class="pagination-bx rounded pagination-lg clearfix primary">
								<ul class="pagination justify-content-center">
									<li class="previous"><a href="javascript:void(0);"><i class="ti-arrow-left"></i> Prev</a></li>
									<li class="active"><a href="javascript:void(0);">1</a></li>
									<li><a href="javascript:void(0);">2</a></li>
									<li><a href="javascript:void(0);">3</a></li>
									<li class="next"><a href="javascript:void(0);">Next <i class="ti-arrow-right"></i></a></li>
								</ul>
							</div>
						</div>
					</div>-->
				</div>
            </div>
		</div>
    </div>
    <!-- Content END-->
<?php include('footer.php'); ?>