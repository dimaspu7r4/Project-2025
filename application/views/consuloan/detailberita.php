<?php
$baca = $rows['dibaca']+1;  
$total_komentar = $this->model_utama->view_where('komentar',array('id_berita' => $rows['id_berita']))->num_rows();
?>        
<!-- Page title -->
<div class="page-title parallax parallax1">
    <div class="section-overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12"> 
                <div class="page-title-heading">
                    <h1 class="title">Berita</h1>
                </div><!-- /.page-title-captions -->  
                <div class="breadcrumbs">
                    <ul>
                        <li class="home"><i class="fa fa-home"></i><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li><a href="<?php echo base_url(); ?>agenda">Berita</a></li>
                        <li><?php echo "$rows[judul]"; ?></li>
                    </ul>                   
                </div><!-- /.breadcrumbs --> 
            </div><!-- /.col-md-12 -->  
        </div><!-- /.row -->  
    </div><!-- /.container -->                      
</div><!-- /.page-title --> 

<!-- Services Details -->
<section class="flat-row services-details">
    <div class="container">
        <div class="row">

            <div class="col-lg-9">
                <div class="item-wrap">
                    <div class="item item-details">
                        <div class="featured-item">
                            <center>
                                <?php 
                                if ($rows['gambar'] !=''){ echo "<img style='width:100%' src='".base_url()."asset/foto_berita/$rows[gambar]' alt='$rows[judul]' class='lazyload'/></a><br><br>"; }
                                if ($rows['keterangan_gambar'] !=''){ echo "<center><p><i><b>Keterangan Gambar :</b> $rows[keterangan_gambar]</i></p></center><br>"; }
                                ?>
                            </center>
                        </div><!-- /.feature-post -->
                        <div class="content-item">
                            <center>    
                                <h2 class="title-item"><?php echo"$rows[judul]"; ?></h2>
                            </center>                         
                            <div class="single-post">
                                <p><?php echo"$rows[isi_berita]"; ?></p> <br/>
                            </div>
                        </div><!-- /.item-wrap --> 
                    </div><!-- /.Col-lg-9 -->
                </div><!-- /.row -->           
            </div><!-- /.container --> 

            <?php include"sidebar.php"; ?>  
        </section>  

