
    <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
    <script>
          $(document).ready(function(){
              $("#provinsi").change(function (){
                  var url = "<?php echo site_url('izin/add_ajax_kab');?>/"+$(this).val();
                  $('#kabupaten').load(url);
                  return false;
              })
     
          $("#kabupaten").change(function (){
                  var url = "<?php echo site_url('izin/add_ajax_kec');?>/"+$(this).val();
                  $('#kecamatan').load(url);
                  return false;
              })
     
          $("#kecamatan").change(function (){
                  var url = "<?php echo site_url('izin/add_ajax_des');?>/"+$(this).val();
                  $('#desa').load(url);
                  return false;
              })
          });
      </script>
<?php
function acak($panjang)
{
    $karakter= 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz123456789';
    $string = '';
    for ($i = 0; $i < $panjang; $i++) {
  $pos = rand(0, strlen($karakter)-1);
  $string .= $karakter{$pos};
    }
    return $string;
}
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
  
<?php include"sidebar.php"; ?>
                <div class="col-lg-9">

                           <?php 
            echo $this->session->flashdata('message');
            $hasilsad = acak(6);
        ?> 
                     <div class="margin-left40">
                            <h1>Permohonan Izin</h1> <br/>

    <form class="contactform style4  clearfix" action="<?php echo base_url(); ?>izin/kirimmm" method="POST" novalidate="novalidate">
 <input type="hidden" name="acak" value="<?php echo"$hasilsad"; ?>">
 <div class="row">
    <div class="col-lg-12">
    <label><b>Permohonan Izin: </b> </label>
    <span class="flat-input"><input type="text" placeholder="Tulisan Jenis Permohonan Izinnya " name='permohonan' id="ktp" required/></span>
</div>
</div>
 <div class="row">
    <div class="col-lg-8">
    <label><b>Nomor KTP : </b> </label>
    <span class="flat-input"><input type="text" placeholder="Masukan Nomor KTP" name='a' id="ktp" required/></span>
</div>
</div>
<div class="row">
 <div class="col-lg-10">
    <label><b>Nama Lengkap: </b> </label>
    <span class="flat-input"><input type="text" placeholder="Masukan Nama Lengkap Sesuai KTP " name='b' id="nama" required/></span>
</div>
</div>
<div class="row">
   <div class="col-lg-7">
    <label><b>Pekerjaan : </b> </label>
    <span class="flat-input"><input type="text" placeholder="Pekerjaan Sesuai Sesuai KTP " name='c' id="pekerjaan" required/></span>
</div>
</div>
<div class="row">
 <div class="col-lg-12">
    <label><b>Alamat : </b> </label>
    <span class="flat-input"><input type="text" placeholder="Masukan Alamat Lengkap" name='d' id="alamat" required/></span>
  </div>
</div>
<div class="row">
  <div class="col-lg-6">
    <label><b>Provinsi : </b> </label>
      <span class="flat-input">
      <select name="e" class="form-control" id="provinsi">
      <option>- Select Provinsi -</option>
      <?php 
        foreach($provinsi as $prov)
        {
          echo '<option value="'.$prov->id.'">'.$prov->nama.'</option>';
        }
      ?>
    </select>

  </span>
</div>
  <div class="col-lg-6">
        <label><b>Kabupaten : </b> </label>

      <span class="flat-input"><select name="f" class="form-control" id="kabupaten">
      <option value=''>Select Kabupaten</option>
    </select></span>
</div>  
</div> <br/>
<div class="row">

  <div class="col-lg-6">
    <label><b>Kecamatan : </b> </label>
      <span class="flat-input"><select name="g" class="form-control" id="kecamatan">
      <option>Select Kecamatan</option>
    </select></span>
</div>
  <div class="col-lg-6">
        <label><b>Kelurahan / Desa  : </b> </label>

      <span class="flat-input"><select name="h" class="form-control" id="desa">
      <option>Select Desa</option>
    </select></span>
</div>  
</div><br/>
<div class="row">
 <div class="col-lg-8">
    <label><b>Nomor HP / Telepon : </b> </label>
    <span class="flat-input"><input type="text" placeholder="Masukan Nomor HP / Telepon" name='i' id="alamat" required/></span>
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

   