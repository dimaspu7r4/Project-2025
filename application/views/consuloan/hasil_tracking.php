<?php
$cek = $this->input->post('kode');
$hasilll = $this->db->query("SELECT * FROM permohonan where kode = '$cek' ")->row_array(); 

?>   
<!-- Page title -->
<div class="page-title parallax parallax1">
    <div class="section-overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12"> 
                <div class="page-title-heading">
                    <h1 class="title">Permohonan Izin</h1>
                </div><!-- /.page-title-captions -->  
                <div class="breadcrumbs">
                    <ul>
                        <li class="home"><i class="fa fa-home"></i><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li>Permohonan Izin</li>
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

             <div class="margin-left40">
                <h1>Permohonan Izin</h1> <br/>

                <form class="contactform style4  clearfix" action="<?php echo base_url(); ?>izin/kirimmm" method="POST" novalidate="novalidate">
                 <input type="hidden" name="acak" value="<?php echo"$hasilsad"; ?>">
                 <div class="row">
                    <div class="col-lg-12">
                        <label><b>Permohonan Izin: </b> </label>
                        <span class="flat-input"><b><input type="text" placeholder="Masukan Nomor KTP" name='a'  value="<?php echo"$hasilll[permohonan]"; ?>" disabled/></b></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-8">
                        <label><b>Nomor KTP : </b> </label>
                        <span class="flat-input"><input type="text" placeholder="Masukan Nomor KTP" name='a'  value="<?php echo"$hasilll[ktp]"; ?>"  disabled/></span>
                    </div>
                </div>
                <div class="row">
                 <div class="col-lg-10">
                    <label><b>Nama Lengkap: </b> </label>
                    <span class="flat-input"><input type="text" placeholder="Masukan Nama Lengkap Sesuai KTP "  value="<?php echo"$hasilll[nama]"; ?>"  disabled/ id="nama" required/></span>
                </div>
            </div>
            <div class="row">
               <div class="col-lg-7">
                <label><b>Pekerjaan : </b> </label>
                <span class="flat-input"><input type="text" placeholder="Pekerjaan Sesuai Sesuai KTP " value="<?php echo"$hasilll[pekerjaan]"; ?>"  disabled//></span>
            </div>
        </div>
        <div class="row">
         <div class="col-lg-12">
            <label><b>Alamat : </b> </label>
            <span class="flat-input"><input type="text" placeholder="Masukan Alamat Lengkap"  value="<?php echo"$hasilll[alamat]"; ?>"  disabled/id="alamat" required/></span>
        </div>
    </div>
    <div class="row">
      <div class="col-lg-6">
        <label><b>Provinsi : </b> </label>
        <span class="flat-input">
            <?php
            $prov = $this->db->query("SELECT * FROM wilayah_provinsi where id = '$hasilll[provinsi]' ")->row_array(); 
            ?>
            <input type="text" placeholder="Masukan Alamat Lengkap"  value="<?php echo"$prov[nama]"; ?>"  disabled id="alamat" required/>

        </span>
    </div>
    <div class="col-lg-6">
        <label><b>Kabupaten : </b> </label>

        <span class="flat-input">        <?php
        $kab = $this->db->query("SELECT * FROM wilayah_kabupaten where id = '$hasilll[kabupaten]' ")->row_array(); 
        ?>
        <input type="text" placeholder="Masukan Alamat Lengkap"  value="<?php echo"$kab[nama]"; ?>"  disabled/id="alamat" required/>
    </span>
</div>  
</div> <br/>
<div class="row">

  <div class="col-lg-6">
    <label><b>Kecamatan : </b> </label>   <span class="flat-input">
     <?php
     $kec = $this->db->query("SELECT * FROM wilayah_kecamatan where id = '$hasilll[kecamatan]' ")->row_array(); 
     ?>
     <input type="text" placeholder="Masukan Alamat Lengkap"  value="<?php echo"$kec[nama]"; ?>"  disabled/id="alamat" required/>
 </span>
</div>
<div class="col-lg-6">
    <label><b>Kelurahan / Desa  : </b> </label>

    <span class="flat-input"> <?php
    $desa = $this->db->query("SELECT * FROM wilayah_desa where id = '$hasilll[desa]' ")->row_array(); 
    ?>
    <input type="text" placeholder="Masukan Alamat Lengkap"  value="<?php echo"$desa[nama]"; ?>"  disabled/id="alamat" required/></span>
</div>  
</div><br/>
<div class="row">
 <div class="col-lg-8">
    <label><b>Nomor HP / Telepon : </b> </label>
    <span class="flat-input"><input type="text" placeholder="Masukan Nomor HP / Telepon" value="<?php echo"$hasilll[hp]"; ?>"  disabled /></span>
</div>
</div>
<div class="row">
 <div class="col-lg-12">
    <label><b>Status dan Keterangan : </b> </label>
    <span class="asd-input"><b><textarea style='width:100%' name='e' placeholder="Pengaduan Anda.." disabled="" required><?php echo"$hasilll[status]"; ?></textarea></b></span>
</div>
</div>



</form>
</div><!-- /.Col-lg-9 -->
</div><!-- /.row --> 

<?php include"sidebar.php"; ?>          
</div><!-- /.container -->   
</section>  

