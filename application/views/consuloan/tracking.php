<?php
$cek = $this->input->post('kode');
?>    <!-- Page title -->
    <div class="page-title parallax parallax1">
        <div class="section-overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12"> 
                    <div class="page-title-heading">
                        <h1 class="title">Tracking Permohonan Izin <?php echo $this->input->post('kode') ; ?></h1>
                    </div><!-- /.page-title-captions -->  
                    <div class="breadcrumbs">
                        <ul>
                            <li class="home"><i class="fa fa-home"></i><a href="<?php echo base_url(); ?>">Home</a></li>
                            <li>Tracking  Permohonan Izin</li>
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
  
<?php include"sidebar.php"; ?>
                <div class="col-lg-9">

                           <?php 
            echo $this->session->flashdata('message');
        ?> 
                     <div class="margin-left40">
                            <h1>Tracking Permohonan Izin</h1> <br/>

    <form class="contactform style4  clearfix" action="<?php echo base_url(); ?>izin/hasil" method="POST" novalidate="novalidate">
 <input type="hidden" name="acak" value="<?php echo"$hasilsad"; ?>">
 <div class="row">
    <div class="col-lg-12">
    <label><b>Masukan Kode Tracking: </b> </label>
    <span class="flat-input"><input type="text" placeholder="Masukan Kode Tracking " name='kode' required/></span>
</div>
</div>


  <div class="row"><div class="col-lg-3">
<span class="flat-input">      <button name="submit" type="submit" class="flat-button" id="submit" title="Submit now">Kirim</button></span>
</div></div>
    </form>
                </div><!-- /.Col-lg-9 -->
            </div><!-- /.row -->           
        </div><!-- /.container -->   
    </section>  

   