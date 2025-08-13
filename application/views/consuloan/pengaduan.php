      
    <!-- Page title -->
    <div class="page-title parallax parallax1">
        <div class="section-overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12"> 
                    <div class="page-title-heading">
                        <h1 class="title">Pengaduan</h1>
                    </div><!-- /.page-title-captions -->  
                    <div class="breadcrumbs">
                        <ul>
                            <li class="home"><i class="fa fa-home"></i><a href="<?php echo base_url(); ?>">Home</a></li>
                            <li>Pengaduan</li>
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
                            <h1>Pengaduan</h1> <br/>

    <form class="contactform style4  clearfix" action="<?php echo base_url(); ?>pengaduan/kirim" method="POST" novalidate="novalidate">
 
<div class="row">
 <div class="col-lg-10">
    <label><b>Nama Lengkap: </b> </label>
    <span class="flat-input"><input type="text" placeholder="Masukan Nama Lengkap  " name='a' id="nama" required/></span>
</div>
</div>
 <div class="row">
    <div class="col-lg-12">
    <label><b>Email: </b> </label>
    <span class="flat-input"><input type="text" placeholder="Masukan Email" name='b' required/></span>
</div>
</div>

<div class="row">
   <div class="col-lg-7">
    <label><b>Kontak Person (HP/Telepon) : </b> </label>
    <span class="flat-input"><input type="text" placeholder="Kontak Person " name='c'  required/></span>
</div>
</div>
<div class="row">
 <div class="col-lg-12">
    <label><b>Alamat : </b> </label>
    <span class="flat-input"><input type="text" placeholder="Masukan Alamat Lengkap" name='d' id="alamat" required/></span>
  </div>
</div>

<div class="row">
 <div class="col-lg-12">
    <label><b>Pengaduan : </b> </label>
    <span class="flat-input"><textarea style='width:100%' name='e' placeholder="Pengaduan Anda.." id="c_message" required></textarea></span>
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

   