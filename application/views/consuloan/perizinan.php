   <!-- Page title -->
    <div class="page-title parallax parallax1">
        <div class="section-overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12"> 
                    <div class="page-title-heading">
                        <h1 class="title">Daftar Perizinan</h1>
                     </div><!-- /.page-title-captions -->  
                    <div class="breadcrumbs">
                        <ul>
                            <li class="home"><i class="fa fa-home"></i><a href="<?php echo base_url(); ?>">Home</a></li>
                            <li>Daftar Perizinan</li>
                        </ul>                   
                    </div><!-- /.breadcrumbs --> 
                </div><!-- /.col-md-12 -->  
            </div><!-- /.row -->  
        </div><!-- /.container -->                      
    </div><!-- /.page-title --> 

    <!-- Blog posts -->
    <section class="flat-row section-project-dynamic">
        <div class="container">
<div class="post-wrap post-grid wrap-column clearfix">


<?php
$no=1;
 foreach ($perizinan->result_array() as $p) {
          //      foreach ($record->result_array() as $p) {
                                                  $isi_berita =(strip_tags($p['keterangan'])); 
                                                  $isi = substr($isi_berita,0,220); 
                                                  $isi = substr($isi_berita,0,strrpos($isi," ")); 

                        ?>

                                           <article class="entry border-shadow flat-column3 clearfix">
                    <div class="entry-border clearfix">
                        <div class="featured-post">
                            <a href="#" data-toggle="modal" data-target="#myModal<?php echo"$no"; ?>" > <img src="<?php echo"".base_url()."/asset/jenis_izin/$p[gambar]"; ?>" alt="<?php echo"$p[nama]"; ?>"></a>
                        </div><!-- /.feature-post -->
                        <div class="content-post">
                            <h2 class="title-post"><a href="single-post.html"><?php echo"$p[nama]"; ?></a></h2>
                        </div><!-- /.contetn-post -->
                    </div><!-- /.entry-border -->
                </article>


<div id="myModal<?php echo"$no"; ?>" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- konten modal-->
            <div class="modal-content">
                <!-- heading modal -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><?php echo"$p[nama]"; ?></h4>
                </div>
                <!-- body modal -->
                <div class="modal-body">
                <div class="flat-accordion">
                                    <?php
                      $detailjenis = $this->db->query("SELECT * FROM detail_jenis where id_jenis = '$p[id_jenis]' "); 

                     foreach ($detailjenis->result_array() as $ro) {

                        ?>  <div class="flat-toggle">
                                        <div class="toggle-title"><?php echo"$ro[nama]"; ?></div>
                                        <div class="toggle-content">
                                            <p><?php echo"$ro[keterangan]"; ?> <br/> 
<a href="<?php echo"$ro[link]"; ?>"><button type="button" class="flat-button" id="submit" title="Submit now">Daftar</button></a></p>
                                        </div>
                                    </div><!-- /toggle -->
                                    <?php } ?>
                                </div><!-- /.accordion -->    
                    <p></p>
              
                </div>
                <!-- footer modal -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>        
</div>


<?php $no++;
 } ?>


                    
            
            </div>       
        </div><!-- /.container -->   
    </section>   
<style>
    .modal-admin {
    /* new custom width */
    width: 75%;
}
</style>