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
@media (max-width: 768px) {
    .scholarship-btn {
        right: 147px; /* Adjust for smaller screens (like mobile) */
        top:60%;
    }
}

</style>

    <!-- header END -->

	<div class="action-area marquee-head marquee">

		<ul>

			<li><a href="#">ADMISSION OPEN for session 2025-26 Class I  to V (English Medium) </a></li>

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

                                        <li><a href="https://sdpskb.com/admission.php">

                                            <div class="ex-bg-img">

                                                <div class="opac">

                                                    <img src="school/icons/ex1.png" alt="">

                                                </div>

                                            </div>

                                        </a></li>

                                        <li><a href="http://sdpskb.com/enrollment.php">

                                            <div class="ex-bg-img">

                                                <div class="opac">

                                                    <img src="school/icons/ex2.png" alt="">

                                                </div>

                                            </div>

                                        </a></li>

                                        <li><a href="http://sdpskb.com/celebrations.php">

                                            <div class="ex-bg-img">

                                                <div class="opac">

                                                    <img src="school/icons/ex3.png" alt="">

                                                </div>

                                            </div>

                                        </a></li>

                                        <li><a href="http://sdpskb.com/schoolsurriculum.php">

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

                    

                    								<p class="text-justify">A child’s desire and deserveness is limitless but only boundary is lack of suitable opportunities.So our motto of education is that each child feels safe, special, secure, nurtured, seeking strength & support.

                    							  

            						       

        								

        							</div>

						    

							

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

									    <li><a href="javascript:void(0)">Mrs Mrs Dakshita Singhal : Principal</a></li>

										<li><a href="javascript:void(0)">Mrs Suman Maheshwari : Incharge </a></li>

										<li><a href="javascript:void(0)">Mrs Hitesh Sharma : Incharge </a></li>

										<li><a href="javascript:void(0)">Mrs Shefali Chitkara : Incharge </a></li>

										<!--<li><a href="javascript:void(0)">Mrs Neelam Raina : Incharge   (ENGLISH & S.ST) </a></li>-->

										<li><a href="javascript:void(0)">Mrs Vijay Maurya : Incharge </a></li>

										<li><a href="javascript:void(0)">Mrs Dolly : Clerical Staff  </a></li>

										<li><a href="javascript:void(0)">Mrs Shailaja : PRT   </a></li>

										<li><a href="javascript:void(0)">Mrs Lajwanti : PRT  </a></li>

										<li><a href="javascript:void(0)">Mrs Mamta kashyap : PRT  </a></li>

										<li><a href="javascript:void(0)">Mrs Jatinder kaur : PRT   </a></li>

										<!--<li><a href="javascript:void(0)">Mrs Nisha : PRT     (EVS & HINDI)   </a></li>-->

										<li><a href="javascript:void(0)">Mrs Padmabati : PRT     </a></li>

										<li><a href="javascript:void(0)">Mrs Meenu Sharma : PRT   </a></li>

										<li><a href="javascript:void(0)">Mrs Mamta Sethi : PRT    </a></li>

										<li><a href="javascript:void(0)">Mrs Dipali : PRT   </a></li>

									 

										<li><a href="javascript:void(0)">Mrs Anita Anand : PRT   </a></li>

 									</ul>

								    </div>

									<!-- <a href="#" class="btn btn-sm">View All</a> -->

									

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

									    <li><a href="javascript:void(0)">Sh. P. K. Aggarwal (CHAIRMAN)</a></li>
<li><a href="javascript:void(0)">Sh. Subhash Khandelwal (PRESIDENT)</a></li>
<li><a href="javascript:void(0)">Sh. Narender Rathi (VICE PRESIDENT)</a></li>
<li><a href="javascript:void(0)">Sh. C. M. Bhasin (SECRETARY)</a></li>
<li><a href="javascript:void(0)">Sh. Uma Shankar Gupta (MANAGER)</a></li>
<li><a href="javascript:void(0)">Sh. Naveen Khurana (TREASURER)</a></li>
<li><a href="javascript:void(0)">Sh. Akhil Jindal (MEMBER)</a></li>


									 

									</ul>

								    </div>

									<!-- <a href="#" class="btn btn-sm">View All</a> -->

									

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

											 

												<h5 class="title">Admission open for classes I to V for session 2025-26.</h5>

											 

										</li>

										<!--<li>-->

										 

											 

										<!--		<h5 class="title">Annual examination will be from 5th - 18th March 2024.</h5>-->

											 

										<!--</li>-->

							

										<li><h5>School office remains open on all working days.</h5></li>
													<li>

										 

											 

												<h5 class="title">Parents please attend the PTM's regularly.</h5>

											 

										</li>

									</ul>

								<!-- 	<a href="#" class="btn btn-sm">View All</a> -->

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

                                <a href="./school/7.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/12.jpeg" /></a>

                                <a href="./school/8.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/11.jpeg" /></a>

                            </div>

                            <div class="d-flex">

                                <a href="./school/9.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/14.jpeg" /></a>

                                <a href="./school/10.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/15.jpeg" /></a>

                            </div>

                            <div class="d-flex">

                                <a href="./school/11.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/16.jpeg" /></a>

                                <a href="./school/12.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/17.jpeg" /></a>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="d-flex">

                                <a href="./school/1.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/18.jpeg" /></a>

                                <a href="./school/2.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/6.jpeg" /></a>

                            </div>

                            <div class="d-flex align-items-center">

                                <div class="footer-logo"><img src="./school/memories/(.png" /></div>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="d-flex">

                                <a href="./school/3.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/2.jpeg" /></a>

                                <a href="./school/4.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/8.jpeg" /></a>

                            </div>

                            <div class="d-flex">

                                <a href="./school/5.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/5.jpeg" /></a>

                                <a href="./school/17.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/17.jpeg" /></a>

                            </div>

                            <div class="d-flex">

                                <a href="./school/15.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/15.jpeg" /></a>

                                <a href="./school/19.jpeg" class="col zoom-img" title="Our Memories"><img src="./school/1.jpeg" /></a>

                            </div>
                        </div>

                    </div>

                </div>

			    </div>

	            



	    	</div>

		</div>

		

    </div>




    <script type="text/javascript"> $(document).ready(function() { $('.popup-gallery').magnificPopup({ delegate: 'a', type: 'image', mainClass: 'mfp-with-zoom', zoom: { enabled: true, duration: 300, easing: 'ease-in-out', opener: function(openerElement) { return openerElement.is('img') ? openerElement : openerElement.find('img'); } }, tLoading: 'Loading image #%curr%...', mainClass: 'mfp-img-mobile', gallery: { enabled: true, navigateByImgClick: true, preload: [0,1] }, image: { tError: '<a href="%url%">The image #%curr%</a> could not be loaded.', titleSrc: function(item) { return item.el.attr('title') + '<small></small>'; } } }); }); $(document).ready(function() { $('.recent-photos').magnificPopup({ delegate: 'a', type: 'image', mainClass: 'mfp-with-zoom', zoom: { enabled: true, duration: 300, easing: 'ease-in-out', opener: function(openerElement) { return openerElement.is('img') ? openerElement : openerElement.find('img'); } }, tLoading: 'Loading image #%curr%...', mainClass: 'mfp-img-mobile', gallery: { enabled: true, navigateByImgClick: true, preload: [0,1] }, image: { tError: '<a href="%url%">The image #%curr%</a> could not be loaded.', titleSrc: function(item) { return item.el.attr('title') + '<small></small>'; } } }); }); </script>

	<!-- Content END-->

<?php include('footer.php'); ?>

<!-- Popup Image -->
<!--<div id="imagePopup" class="popup-overlay">-->
<!--    <div class="popup-content">-->
<!--        <span class="close-popup">&times;</span>-->
<!--        <img src="images/popup.png" alt="Popup Image">-->
<!--    </div>-->
<!--</div>-->

<!--<style>-->
<!--.popup-overlay {-->
<!--    display: none;-->
<!--    position: fixed;-->
<!--    z-index: 9999;-->
<!--    top: 0;-->
<!--    left: 0;-->
<!--    width: 100%;-->
<!--    height: 100%;-->
<!--    background-color: rgba(0, 0, 0, 0.8);-->
<!--}-->

<!--.popup-content {-->
<!--    position: relative;-->
<!--    margin: auto;-->
<!--    padding: 20px;-->
<!--    width: 80%;-->
<!--    max-width: 700px;-->
<!--    top: 50%;-->
<!--    transform: translateY(-50%);-->
<!--}-->

<!--.popup-content img {-->
<!--    width: 100%;-->
<!--    height: auto;-->
<!--    display: block;-->
<!--}-->

<!--.close-popup {-->
<!--    position: absolute;-->
<!--    right: 10px;-->
<!--    top: 10px;-->
<!--    color: #fff;-->
<!--    font-size: 30px;-->
<!--    font-weight: bold;-->
<!--    cursor: pointer;-->
<!--    background: rgba(0, 0, 0, 0.5);-->
<!--    width: 40px;-->
<!--    height: 40px;-->
<!--    line-height: 40px;-->
<!--    text-align: center;-->
<!--    border-radius: 50%;-->
<!--}-->

<!--.close-popup:hover {-->
<!--    background: rgba(0, 0, 0, 0.8);-->
<!--}-->
<!--</style>-->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show popup after 2 seconds
    setTimeout(function() {
        document.getElementById('imagePopup').style.display = 'block';
    }, 2000);

    // Close popup when clicking the close button
    document.querySelector('.close-popup').addEventListener('click', function() {
        document.getElementById('imagePopup').style.display = 'none';
    });

    // Close popup when clicking outside the image
    document.getElementById('imagePopup').addEventListener('click', function(e) {
        if (e.target === this) {
            this.style.display = 'none';
        }
    });
});
</script>

