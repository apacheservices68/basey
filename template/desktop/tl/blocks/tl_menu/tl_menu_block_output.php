<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 24/12/2018
 * Time: 10:08
 */
?>
<header class="header">
    <ul class="list-right">
        <li><a class="btn-round" href="#" title=""><i class="fa fa-cloud-upload"></i></a></li>
        <li><a class="btn-round" href="#" title="Tìm chúng tôi trên Google Plus"><i class="fa fa-google-plus"></i></a></li>
        <li><a class="btn-round" href="#" title="Tìm chúng tôi trên Facebook"><i class="fa fa-facebook"></i></a></li>
    </ul>
</header>
<nav class="navbar navbar-default main-nav">
    <div class="container-fluid">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <i class="fa fa-bars"></i>
            </button>
            <a class="navbar-brand logo" href="#"><img src="../assets/images/ttcuoi-logo.png" alt=""></a>
        </div>
        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <form class="navbar-form navbar-left frm-search-1" role="search">
                <div class="form-group">
                    <input type="text" class="form-control" placeholder="Tìm kiếm">
                </div>
                <a class="btn-search btn-searchsg" href="#" title=""><i class="fa fa-search"></i></a>
            </form>
            <a href="#" class="btn-upload-1">Đăng bài</a>
            <ul class="nav navbar-nav navbar-left navbar-1">
                <li class="active"><a  href="#" title="Hot">Hot</a></li>
                <li><a href="#" title="Mới">Mới</a></li>
                <li class="dropdown">
                    <a tabindex="0" data-toggle="dropdown" data-submenu href="http://www.google.com.vn" class="dropdown-toggle disabled">Báo cười <b class="caret"></b></a>
                    <a class="dropdown-toggle outer-caret" data-toggle="dropdown" href="javascript:void(0)"><b class="caret"></b></a>
                    <ul class="dropdown-menu">
                        <li class="dropdown sub-menu">
                            <a   data-submenu href="http://www.google.com.vn" class="dropdown-toggle disabled">Báo 1 </a>
                            <a tabindex="-1" class="dropdown-toggle outer-caret" data-toggle="dropdown" href="javascript:void(0)"><b class="caret"></b></a>
                            <ul class="dropdown-menu">
                                <li><a tabindex="0">Submenu-2</a></li>
                                <li><a tabindex="0">Submenu-2</a></li>
                            </ul>
                        </li>
                        <li><a tabindex="0">Submenu-1</a></li>
                        <li><a tabindex="0">Submenu-1</a></li>

                    </ul>
                </li>

                <li><a href="#" title="Clip hài">Clip hài</a></li>
                <li><a href="#" title="Tranh biếm">Tranh biếm</a></li>
                <li><a href="#" title="Tranh chế">Tranh chế</a></li>
                <li><a href="#" title="Cộng đồng">Cộng đồng</a></li>
                <li><a href="#" title="Góc bình luận">Góc bình luận</a></li>
            </ul>
        </div><!-- /.navbar-collapse -->
    </div><!-- /.container-fluid -->
</nav>
<div class="container main">
    <div class="row">
        <section class="content content-hot col-md-8 col-sm-8">
            <div class="row">
                <div class="col-md-8">
                    <form class="frm-share">
                        <div class="form-group">
                            <input type="text" class="form-control" id="txt-share" placeholder="Bạn có gì gì hay muốn chia sẻ... ngắn gọn trong 150 từ">
                        </div>
                        <div id="jsimg" class="upload upload-img">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div id="actions" class="row">
                                        <div class="col-lg-12">
                                            <!-- The fileinput-button span is used to style the file input field as button -->
                                            <span class="btn  btn-warning fileinput-button btn-xs">
												<i class="glyphicon glyphicon-plus"></i>
												<span>Chọn hình...</span>
											</span>
                                            <span class="noted">Ảnh JPG, JPEG, PNG, GIF. Dung lượng không quá 4MB.</span>
                                        </div>

                                        <!--  <div class="col-lg-5">

                                           <span class="fileupload-process">
                                             <div id="total-progress" class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                                               <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
                                             </div>
                                           </span>
                                         </div> -->

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="jsvideo" class="upload upload-video">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div id="actions" class="row">
                                        <div class="col-lg-12">
                                            <!-- The fileinput-button span is used to style the file input field as button -->
                                            <span class="btn  btn-warning fileinput-button btn-xs">
												<i class="glyphicon glyphicon-plus"></i>
												<span>Chọn video...</span>
											</span>
                                            <span class="noted">Video mp4, wav. Thời lượng không quá 25 giây.</span>
                                        </div>

                                        <!--   <div class="col-lg-5">

                                            <span class="fileupload-process">
                                              <div id="total-progress" class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                                                <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
                                              </div>
                                            </span>
                                          </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="upload upload-link">
                            <div class="form-group">
                                <input class="form-control txt-link" type="text" name="" id="">
                            </div>
                            <p class="noted">Hỗ trợ liên kết Youtube, Vimeo, Zing TV và FPT Play.</p>
                        </div>
                        <a class="btn-image" href="#"><i class="fa fa-camera"></i></a>
                        <a class="btn-video" href="#"><i class="fa fa-youtube-play"></i></a>
                        <a class="btn-link" href="#"><i class="fa fa-link"></i></a>
                        <button type="button" class="btn-share" data-toggle="modal" data-target="#popup-noti">Chia sẽ</button>
                        <!-- images -->
                        <div class="block-upload block-img">
                            <p class="preview">
									<span>
										<img src="../assets/images/thumbs/photo-1.jpg" alt="">
										<i class="fa fa-picture-o"></i>
									</span>
                            </p>
                            <a class="btn-close" href="javascript:void(0);"><i class="fa fa-times"></i></a>
                        </div>
                        <!-- video -->
                        <div class="block-upload block-video">
                            <p class="preview">
									<span>
										<img src="../assets/images/img-video.jpg" alt="">
									</span>
                            </p>
                            <a class="btn-close" href="javascript:void(0);"><i class="fa fa-times"></i></a>
                        </div>
                        <!-- link -->
                        <div class="block-upload block-link">

                            <p class="preview">
									<span>
										<img src="../assets/images/thumbs/photo-1.jpg" alt="">
										<i class="fa fa-play"></i>
									</span>
                            </p>
                            <a class="btn-close" href="javascript:void(0);"><i class="fa fa-times"></i></a>
                        </div>
                    </form>
                </div>
            </div>
            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Căn bệnh quái ác!</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>

                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-2.jpg" alt=""></a>
                </div>
            </article>
            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">test abc hài vl 123!</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-1.jpg" alt=""></a>
                </div>
            </article>
            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Video hài không nhịn được cười!</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="http://player.vimeo.com/video/39683393?api=1&amp;player_id=player_1" allowfullscreen=""></iframe>
                        </div>
                    </div>
                </div>
            </article>

            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Tin đồn và tác hại của facebook</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-3.jpg" alt=""></a>
                </div>
            </article>
            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Chuyên đề nhậu nhẹt</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-4.jpg" alt=""></a>
                </div>
            </article>
            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Đồng hành cùng Seagames</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-9.jpg" alt=""></a>
                </div>
            </article>
            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Nghệ thuật nói lái "vui là chính"</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-5.jpg" alt=""></a>
                </div>
            </article>
            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Những con đường đắc nhất thế giới</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-6.jpg" alt=""></a>
                </div>
            </article>

            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Căn bệnh quái ác!</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>

                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-2.jpg" alt=""><span class="bottom-img"></span></a>
                </div>
            </article>
            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">test abc hài vl 123!</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-1.jpg" alt=""></a>
                </div>
            </article>
            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Video hài không nhịn được cười!</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="http://player.vimeo.com/video/39683393?api=1&amp;player_id=player_1" allowfullscreen=""></iframe>
                        </div>
                    </div>
                </div>
            </article>

            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Tin đồn và tác hại của facebook</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-3.jpg" alt=""></a>
                </div>
            </article>
            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Chuyên đề nhậu nhẹt</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-4.jpg" alt=""></a>
                </div>
            </article>
            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Đồng hành cùng Seagames</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-9.jpg" alt=""></a>
                </div>
            </article>
            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Nghệ thuật nói lái "vui là chính"</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-5.jpg" alt=""></a>
                </div>
            </article>
            <article class="art-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="scroll-to">
                            <h2><a href="#" title="">Những con đường đắc nhất thế giới</a></h2>
                            <ul class="list-1 list-inline">
                                <li><a href="#" title="">Bi Bụng Bự </a></li>
                                <li><a href="#" title="">25.10.2015 6:30 </a></li>
                            </ul>
                            <ul class="list-5 list-inline">
                                <li><a href="#" title="999 lượt xem">999 lượt xem</a></li>
                                <li><a href="#" title="10 bình luận">10 bình luận</a></li>
                            </ul>
                            <ul class="list-4">
                                <li><a href="#" title=""><i class="fa fa-thumbs-up"></i> 200</a></li>
                                <li><a href="#" title=""><i class="fa fa-thumbs-down"></i> 100</a></li>
                                <li><a href="#" title=""><i class="fa fa-facebook"></i> 900 </a></li>
                                <li class="btn-chiase"><a href="#" title="">Chia sẻ</a></li>
                            </ul>
                        </div>
                    </div>
                    <a class="thumb col-md-8" href="#" title=""><img class="lazy" src="../assets/images/transparent.png" data-original="../images/photo/img-6.jpg" alt=""></a>
                </div>
            </article>
            <a class="btn-more" href="#" title="Xem tiếp">Xem tiếp</a>
        </section>
        <aside class="sidebar col-md-4 col-sm-4">
            <div class="block-bar">
                <h3><a href="#" title="">Góc bàn luận</a></h3>
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" src="https://player.vimeo.com/video/144008517" allowfullscreen=""></iframe>
                </div>
                <h4><a href="#" title="">Truyện manga đẹp lung linh.</a></h4>
            </div>
            <div class="block-bar block-qc">
                <a  href="#" title=""><img src="../assets/images/qc.jpg" alt=""></a>
            </div>
            <div class="block-bar">
                <h3><a href="#" title="">Mới nhất</a></h3>
                <!-- <div class="embed-responsive embed-responsive-16by9">
                   <iframe class="embed-responsive-item" src="https://player.vimeo.com/video/142716939" allowfullscreen=""></iframe>
                </div> -->
                <article class="art-bar">
                    <a class="style" href="#" title=""><img src="../assets/images/thumbs/photo-1.jpg" alt=""></a>
                    <h4><a href="#" title="">Lần đầu tiên cả 6 "Quang Lê" cùng hát.</a></h4>
                </article>
                <article class="art-bar">
                    <a class="style" href="#" title=""><img src="../assets/images/thumbs/photo-2.jpg" alt=""></a>
                    <h4><a href="#" title="">Truyện manga đẹp lung linh.</a></h4>
                </article>
                <article class="art-bar">
                    <a class="style" href="#" title=""><img src="../assets/images/thumbs/photo-3.jpg" alt=""></a>
                    <h4><a href="#" title="">Hãy cùng làm cuộc sống tốt đẹp hơn</a></h4>
                </article>
                <article class="art-bar">
                    <a class="style" href="#" title=""><img src="../assets/images/thumbs/photo-4.jpg" alt=""></a>
                    <h4><a href="#" title="">Nhà thiết kế đẹp quá chừng</a></h4>
                </article>
                <article class="art-bar">
                    <a class="style" href="#" title=""><img src="../assets/images/thumbs/photo-5.jpg" alt=""></a>
                    <h4><a href="#" title="">Hình hài quá cười muốn té ngửa lun</a></h4>
                </article>
            </div>
            <div class="block-bar block-qc">
                <a  href="#" title=""><img src="../assets/images/qc-1.jpg" alt=""></a>
            </div>
            <div class="block-bar">
                <h3><a href="#" title="">Fan page</a></h3>
                <article class="art-bar-1">
                    <a href="#" title=""><img src="../assets/images/thumbs/photo-1.jpg" alt=""><i class="fa fa-play-circle-o"></i></a>
                    <h4><a href="#" title="">Mặt cha này hài vãi</a></h4>
                </article>
                <article class="art-bar-1">
                    <a href="#" title=""><img src="../assets/images/thumbs/photo-2.jpg" alt=""><i class="fa fa-play-circle-o"></i></a>
                    <h4><a href="#" title="">Hãy cùng làm cuộc sống tốt đẹp hơn</a></h4>
                </article>
                <article class="art-bar-1">
                    <a href="#" title=""><img src="../assets/images/thumbs/photo-3.jpg" alt=""><i class="fa fa-play-circle-o"></i></a>
                    <h4><a href="#" title="">Nhà thiết kế đẹp quá chừng</a></h4>
                </article>
                <article class="art-bar-1">
                    <a href="#" title=""><img src="../assets/images/thumbs/photo-4.jpg" alt=""><i class="fa fa-play-circle-o"></i></a>
                    <h4><a href="#" title="">Hình hài quá cười muốn té ngửa lun</a></h4>
                </article>
                <article class="art-bar-1">
                    <a href="#" title=""><img src="../assets/images/thumbs/photo-5.jpg" alt=""><i class="fa fa-play-circle-o"></i></a>
                    <h4><a href="#" title="">Lần đầu tiên cả 6 "Quang Lê" cùng hát.</a></h4>
                </article>
            </div>

            <div class="block-bar ">
                <h3><a href="#" title="">Fan page</a></h3>
                <img src="../assets/images/fanpage.png" alt="">
            </div>
            <div class="block-bar scroll-top">
                <h3><a href="#" title="">Báo tuổi trẻ cười</a></h3>
                <article class="art-bar-1">
                    <a href="#" title=""><img src="../assets/images/photo/img-5.jpg" alt=""></a>
                    <h4><a href="#" title="">Sự học ngày nay</a></h4>
                </article>
                <article class="art-bar-1">
                    <a href="#" title=""><img src="../assets/images/photo/img-2.jpg" alt=""></a>
                    <h4><a href="#" title="">Hãy cùng làm cuộc sống tốt đẹp hơn</a></h4>
                </article>
                <article class="art-bar-1">
                    <a href="#" title=""><img src="../assets/images/photo/img-3.jpg" alt=""></a>
                    <h4><a href="#" title="">Tin đồn và tác hại của facebook</a></h4>
                </article>
                <article class="art-bar-1">
                    <a href="#" title=""><img src="../assets/images/photo/img-4.jpg" alt=""></a>
                    <h4><a href="#" title="">Chuyên đề nhậu nhẹt</a></h4>
                </article>
            </div>
        </aside>
    </div>
</div>
<footer class="footer">
    <div class="top-footer">
        <ul class="container list-left">
            <li><a href="#" title="">Tuổi Trẻ Online</a></li>
            <li><a href="#" title="">Tuoitrenews</a></li>
            <li><a href="#" title="">Truyền hình Tuổi Trẻ</a></li>
            <li><a href="#" title="">Tuổi Trẻ Cuối Tuần</a></li>
            <li class="google"><a href="#" title=""><i class="fa fa-google-plus"></i></a></li>
            <li class="facebook"><a href="#" title=""><i class="fa fa-facebook"></i></a></li>
        </ul>
    </div>
    <div class="container">
        <a class="logo-footer" href="#" title="logo"><img alt="" src="../assets/images/logo-footer.png"></a>
        <p class="float-l">
            <strong>© Copyright 2014 TUOITRE.VN</strong>, All rights reserved <br>
            ® Tuổi Trẻ Online giữ bản quyền nội dung trên website này.
        </p>
        <p class="float-r">
            <a href="#" title="Thông tin Toà soạn">Thông tin Toà soạn</a> -
            <a href="#" title="Thông tin Thành Đoàn">Thông tin Thành Đoàn</a> -
            <a href="#" title="Liên hệ Quảng cáo">Liên hệ Quảng cáo</a> <br>
            <span>Điện thoại liên hệ: <strong>0918.033.133</strong></span>
        </p>
    </div>
</footer>
<a class="btn-top" href="javascript:void(0)" title="Top"><i class="fa fa-chevron-up"></i></a>
<div class="modal fade" id="popupInfoU" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Thông tin người đăng.</h4>
            </div>
            <div class="modal-body">
                <form id="" class="frm-info">
                    <div class="form-group">
                        <label for="name">Họ và tên</label>
                        <input type="text" class="form-control" id="name" placeholder="">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">Email</label>
                        <input type="email" class="form-control" id="exampleInputEmail1" placeholder="">
                    </div>
                    <div class="form-group">
                        <!--capcha -->
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Gửi</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="popup-noti" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Thông báo</h4>
            </div>
            <div class="modal-body">
                <div class="text-center" style="font-size: 18px;">Bạn đã đăng bài thành công!</div>
            </div>
        </div>
    </div>
</div>
<div class="banner-160 banner-left"><img style="width: 120px;"  alt="" src="../assets/images/banner-9.jpg"></div>
<div class="banner-160 banner-right"><img style="width: 120px;" alt="" src="../assets/images/banner-9.jpg"></div>
