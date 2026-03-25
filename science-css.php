<?php


ob_start();
include("configuration/function-include.php"); $nav='home'; include('header.php'); ?>
<style>
    .owl-slider .slide-item-img img{
    display: inline-block; 
    width: 100%;  
    height: 500px!important; 
    margin-bottom: 30px;
  }
</style>
    <!-- header END -->
	<div class="action-area marquee-head marquee">
		<ul>
			<li><a href="#">ADMISSION OPEN for session 2021-22 Class I to V (English Medium) Special concession due to Covid -19 upto March 2021</a></li>
		</ul>
	</div>
    <!-- Content -->
    <div class="page-content bg-white">
        <!-- Slider Banner -->
        <!-- Main Slider -->
        <div class="owl-slider owl-carousel owl-theme owl-btn-center-lr dots-none">
        <?php
					$i = 0;
					$sql_slider = "Select * from sh_banner_slider order by displayorder asc";
					$query_slider = mysqli_query($conn, $sql_slider);
						while($res_slider = mysqli_fetch_array($query_slider)){
							$i++;
				?>
			<div class="item slide-item">
				<div class="slide-item-img"><img src="upload/banner/<?php echo $res_slider['img']; ?>" class="img-responsive" alt="<?php echo $res_slider['title'];?>"/></div>
				
			</div>
            <?php } ?>
		</div> 
		<!-- Slider Banner -->
		<div class="content-block">
			
            <div class="section-full ex-box">
                <div class="container">
					<div class="row">
					    <div class="ex-link js-reveal" style="margin: 0 auto;">
                                <div class="ex-link-in">
                                    <ul>
                                        <li><a href="#">
                                            <div class="ex-bg-img">
                                                <div class="opac">
                                                    <img src="school/icons/ex1.png" alt="">
                                                </div>
                                            </div>
                                        </a></li>
                                        <li><a href="#">
                                            <div class="ex-bg-img">
                                                <div class="opac">
                                                    <img src="school/icons/ex2.png" alt="">
                                                </div>
                                            </div>
                                        </a></li>
                                        <li><a href="#">
                                            <div class="ex-bg-img">
                                                <div class="opac">
                                                    <img src="school/icons/ex3.png" alt="">
                                                </div>
                                            </div>
                                        </a></li>
                                        <li><a href="#">
                                            <div class="ex-bg-img">
                                                <div class="opac">
                                                    <img src="school/icons/ex4.png" alt="">
                                                </div>
                                            </div>
                                        </a></li>
                                    </ul>
                                </div>
                            </div>
				      
			    	</div>
				</div>
            </div>
            <!-- About Us -->
            <div class="section-full bg-white content-inner-2" style="background-image:url(images/pattern/pt1.png);">
                <div class="container">
					<div class="row" style="background:#fff;">
					     <div class="col-md-12 wel">
							<div class="welcome-box">
								<h2>Welcome to S.D. PUBLIC SCHOOL</h2>
							
                                   
                               </div>
                            </div>
                           <div class="col-md-7">
                               <div class="wlcome">
                                    <p class="text-justify">To enhance the learning experience of our children while inspiring, motivating and guiding them to do their best in safe, non-threatening environment. Our vision is to develop well rounded, confident, responsible balanced achiever with full potential a successful good citizen. We aim to provide all aspects of organizational life, informs planning and develop values & policies.</p>
						    
                               </div>
							</div>        
                            <div class="col-md-5" >
                                <div  style="padding: 15px 25px 25px 25px;">
                                    <img src="school/image/SCHOOL.jpg" alt="S.D. PUBLIC SCHOOL Recognised by MCD" class="img-thumbnail"> 
                                </div>
                            </div>
							
						
					</div>
				</div>
            </div>
            <!-- About Us -->
            <div class="section-full bg-white" style="background-image:url(images/pattern/pt1.png);">
                <div class="container">
					<div class="row">
						<div class="col-md-8 wel">
						    <div class="welcome-box">
								<h2>Facilities</h2>
							
    							<div class="row" style="margin-top: 25px;">
                                    <div class="col-md-6">
                                        <div class="set-box fac-1" style="background-image: url(school/facilities/science.jpg)">
                                            <a class="tab-over" href="#"><span>Science labs</span></a>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="set-box fac-3" style="background-image: url(school/facilities/library.jpg)">
                                            <a class="tab-over" href="#"><span>Library</span></a>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="set-box fac-3" style="background-image: url(school/facilities/computer.jpg)">
                                            <a class="tab-over" href="#"><span>Computer lab</span></a>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="set-box fac-2" style="background-image: url(school/facilities/fun.jpg)">
                                            <a class="tab-over" href="#"><span>Fun-Activity room</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
						</div>
						<div class="col-md-4">
						    <div class="principal-msg">
        								<h2>PRINCIPAL MESSAGE</h2>
            						            	<img src="school/principal/principal.jpeg" width="100" class="img-circle" style="height: 103px; border: 4px solid #1F45FC;">
                    									<h3>Mrs Dakshita Singhal <br> <strong><span><br> Principal <br> S.D. PUBLIC SCHOOL Recognised by MCD</span></strong></h3> 
                    									<br><br>
                    									<p class="text-justify">While academic excellence is absolutely necessary surely it should be a process in which bought the teacher  and taught explore  not only the outer world but also their own thinking  and behaviour, learn to live , to enjoy life to its fullest.</p>
                    
                    								<p class="text-justify">A child’s desire and deserveness is limitless but only boundary is lack of suitable opportunities.So our motto of education is that each child feels safe, special, secure, nurtured, seeking strength & support. <a href="#">+ read more</a></div>
						    
							
						</div>
					</div>
				</div>
            </div>
          
            <div class="section-full content-inner-2 bg-gray">
                <div class="container">
					<div class="row">
						<div class="col-lg-4 col-md-12 col-sm-12 col-12">
							<div class="action-box">
								<div class="head">
									<h4 class="title">Staff Members</h4>
								</div>
								<div class="action-area">
								    <div class="action-area marquee1">
								        <ul>
									    <li><a href="javascript:void(0)">Mrs Anjali Bhatnagar : Principal</a></li>
										<li><a href="javascript:void(0)">Mrs Suman Maheshwari : Incharge    (S.St & HINDI)</a></li>
										<li><a href="javascript:void(0)">Mrs Hitesh Sharma : Incharge   (CRAFT & HINDI)</a></li>
										<li><a href="javascript:void(0)">Mrs Shefali Chitkara : Incharge   (COMPUTER)</a></li>
										<li><a href="javascript:void(0)">Mrs Neelam Raina : Incharge   (ENGLISH & S.ST) </a></li>
										<li><a href="javascript:void(0)">Mrs Vijay Maurya : Incharge   (ENGLISH & MATHS) </a></li>
										<li><a href="javascript:void(0)">Mrs Dolly : Clerical Staff  </a></li>
										<li><a href="javascript:void(0)">Mrs Shailaja : PRT     (MATH & S.ST)  </a></li>
										<li><a href="javascript:void(0)">Mrs Lajwanti : PRT     (EVS & HINDI)  </a></li>
										<li><a href="javascript:void(0)">Mrs Mamta kashyap : PRT    (G.K & HINDI)   </a></li>
										<li><a href="javascript:void(0)">Mrs Jitender kaur : PRT    ( ENGLISH & G.K)   </a></li>
										<li><a href="javascript:void(0)">Mrs Nisha : PRT     (EVS & HINDI)   </a></li>
										<li><a href="javascript:void(0)">Mrs Padmabati : PRT    (MATHS & SCIENCE )   </a></li>
										<li><a href="javascript:void(0)">Mrs Meenu Sharma : PRT   (MATH  & G.K )   </a></li>
										<li><a href="javascript:void(0)">Mrs Mamta Sethi : PRT    (SCIENCE & ENGLISH )   </a></li>
										<li><a href="javascript:void(0)">Mrs Dipali : PRT    (ENGLISH & S.ST )   </a></li>
										<li><a href="javascript:void(0)">Mrs Annu sharma : PRT     (ART & CRAFT & HINDI)   </a></li>
										<li><a href="javascript:void(0)">Mrs Anita Anand : PRT     (SCIENCE & G.K)   </a></li>
										<li><a href="javascript:void(0)">Mrs Latika : PRT     (ENGLISH & SCIENCE)   </a></li>
									</ul>
								    </div>
									<a href="#" class="btn btn-sm">View All</a>
									
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-12 col-sm-12 col-12">
							<div class="action-box">
								<div class="head">
									<h4 class="title">Management Members</h4>
								</div>
								<div class="action-area">
								    <div class="action-area marquee1">
								        <ul>
									    <li><a href="javascript:void(0)">Mrs Anjali Bhatnagar : Principal</a></li>
										<li><a href="javascript:void(0)">Mrs Suman Maheshwari : Incharge    (S.St & HINDI)</a></li>
										<li><a href="javascript:void(0)">Mrs Hitesh Sharma : Incharge   (CRAFT & HINDI)</a></li>
										<li><a href="javascript:void(0)">Mrs Shefali Chitkara : Incharge   (COMPUTER)</a></li>
										<li><a href="javascript:void(0)">Mrs Neelam Raina : Incharge   (ENGLISH & S.ST) </a></li>
										<li><a href="javascript:void(0)">Mrs Vijay Maurya : Incharge   (ENGLISH & MATHS) </a></li>
										<li><a href="javascript:void(0)">Mrs Dolly : Clerical Staff  </a></li>
										<li><a href="javascript:void(0)">Mrs Shailaja : PRT     (MATH & S.ST)  </a></li>
										<li><a href="javascript:void(0)">Mrs Lajwanti : PRT     (EVS & HINDI)  </a></li>
										<li><a href="javascript:void(0)">Mrs Mamta kashyap : PRT    (G.K & HINDI)   </a></li>
										<li><a href="javascript:void(0)">Mrs Jitender kaur : PRT    ( ENGLISH & G.K)   </a></li>
										<li><a href="javascript:void(0)">Mrs Nisha : PRT     (EVS & HINDI)   </a></li>
										<li><a href="javascript:void(0)">Mrs Padmabati : PRT    (MATHS & SCIENCE )   </a></li>
										<li><a href="javascript:void(0)">Mrs Meenu Sharma : PRT   (MATH  & G.K )   </a></li>
										<li><a href="javascript:void(0)">Mrs Mamta Sethi : PRT    (SCIENCE & ENGLISH )   </a></li>
										<li><a href="javascript:void(0)">Mrs Dipali : PRT    (ENGLISH & S.ST )   </a></li>
										<li><a href="javascript:void(0)">Mrs Annu sharma : PRT     (ART & CRAFT & HINDI)   </a></li>
										<li><a href="javascript:void(0)">Mrs Anita Anand : PRT     (SCIENCE & G.K)   </a></li>
										<li><a href="javascript:void(0)">Mrs Latika : PRT     (ENGLISH & SCIENCE)   </a></li>
									</ul>
								    </div>
									<a href="#" class="btn btn-sm">View All</a>
									
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-12 col-sm-12 col-12">
							<div class="action-box">
								<div class="head">
									<h4 class="title">Notice Board</h4>
								</div>
								<div class="action-area">
									<ul class="blog-artical">
										<li>
											<a href="#">
												<div class="date">
													<span>1</span>
													<strong>Jan</strong>
												</div>
												<h5 class="title">New Year Celebration</h5>
											</a>
										</li>
										<li>
											<a href="#">
												<div class="date">
													<span>26</span>
													<strong>Jan</strong>
												</div>
												<h5 class="title">Republic Day Celebration.</h5>
											</a>
										</li>
										<li>
											<a href="#">
												<div class="date">
													<span>06</span>
													<strong>Mar</strong>
												</div>
												<h5 class="title">Result Declaration</h5>
											</a>
										</li>
									</ul>
									<a href="#" class="btn btn-sm">View All</a>
								</div>
							</div>
						</div>
					</div>
				</div>
            </div>
			<div class="section-full bg-white">
			    <div class="container-fluid wel">
			        <div class="recent-photos welcome-box">
                    <h2 class="title-main">Our Memories</h2>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex">
                                <a href="./school/memories/CE.jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/CE.jpg" /></a>
                                <a href="./school/memories/C1.jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/C1.jpg" /></a>
                            </div>
                            <div class="d-flex">
                                <a href="./school/memories/CELE (2).jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/CELE (2).jpg" /></a>
                                <a href="./school/memories/CE2.jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/CE2.jpg" /></a>
                            </div>
                            <div class="d-flex">
                                <a href="./school/memories/CEL8.jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/CEL8.jpg" /></a>
                                <a href="./school/memories/CEL9.jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/CEL9.jpg" /></a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex">
                                <a href="./school/memories/CEL5.jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/CEL5.jpg" /></a>
                                <a href="./school/memories/CEL6.jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/CEL6.jpg" /></a>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="footer-logo"><img src="./school/memories/footer-logo.png" /></div>
                            </div>
                        </div>
                        <div class="col-md-4"><div class="d-flex">
                                <a href="./school/memories/CEL7.jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/CEL7.jpg" /></a>
                                <a href="./school/memories/CELEBRATION.jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/CELEBRATION.jpg" /></a>
                            </div>
                            <div class="d-flex">
                                <a href="./school/memories/CEL13.jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/CEL13.jpg" /></a>
                                <a href="./school/memories/CEL10.jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/CEL10.jpg" /></a>
                            </div>
                            <div class="d-flex">
                                <a href="./school/memories/CEL11.jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/CEL11.jpg" /></a>
                                <a href="./school/memories/CEL12.jpg" class="col zoom-img" title="Our Memories"><img src="./school/mem/CEL12.jpg" /></a>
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
<script type="text/javascript"> $(document).ready(function() { $('.popup-gallery').magnificPopup({ delegate: 'a', type: 'image', mainClass: 'mfp-with-zoom', zoom: { enabled: true, duration: 300, easing: 'ease-in-out', opener: function(openerElement) { return openerElement.is('img') ? openerElement : openerElement.find('img'); } }, tLoading: 'Loading image #%curr%...', mainClass: 'mfp-img-mobile', gallery: { enabled: true, navigateByImgClick: true, preload: [0,1] }, image: { tError: '<a href="%url%">The image #%curr%</a> could not be loaded.', titleSrc: function(item) { return item.el.attr('title') + '<small></small>'; } } }); }); $(document).ready(function() { $('.recent-photos').magnificPopup({ delegate: 'a', type: 'image', mainClass: 'mfp-with-zoom', zoom: { enabled: true, duration: 300, easing: 'ease-in-out', opener: function(openerElement) { return openerElement.is('img') ? openerElement : openerElement.find('img'); } }, tLoading: 'Loading image #%curr%...', mainClass: 'mfp-img-mobile', gallery: { enabled: true, navigateByImgClick: true, preload: [0,1] }, image: { tError: '<a href="%url%">The image #%curr%</a> could not be loaded.', titleSrc: function(item) { return item.el.attr('title') + '<small></small>'; } } }); }); </script>