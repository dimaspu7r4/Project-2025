<?php 



        $prov = $this->db->query("SELECT * FROM wilayah_provinsi where id = '$rows[provinsi]' ")->row_array(); 
        $kab = $this->db->query("SELECT * FROM wilayah_kabupaten where id = '$rows[kabupaten]' ")->row_array(); 
        $kec = $this->db->query("SELECT * FROM wilayah_kecamatan where id = '$rows[kecamatan]' ")->row_array(); 
        $desa = $this->db->query("SELECT * FROM wilayah_desa where id = '$rows[desa]' ")->row_array(); 

    echo "<div class='col-md-12'>
              <div class='box box-info'>
                <div class='box-header with-border'>
                  <h3 class='box-title'>LIhat dan Balas Pengaduan</h3>
                </div>
              <div class='box-body'>";
              $attributes = array('class'=>'form-horizontal','role'=>'form');
              echo form_open_multipart($this->uri->segment(1).'/detail_izin/'.$rows['id_permohonan'],$attributes); 
          echo "<div class='col-md-12'>";
                    if (isset($_POST['submit'])){
                       echo "<div class='alert alert-success alert-dismissible fade in' role='alert'> 
                                <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                <span aria-hidden='true'>×</span></button> <strong>Success!</strong> - Email success Terkirim ke $_POST[b].
                              </div>";
                    }
                  echo "<table class='table table-condensed table-bordered'>
                  <tbody><input type='hidden'  name='id' value='$rows[id_permohonan]'>

                    <tr><th width='120px' scope='row'>Permohonan</th>  <td><input type='text' class='form-control' name='a' value='$rows[permohonan]' readonly='on'></td></tr>
                    <tr><th width='120px' scope='row'>Nama Pengirim</th>  <td><input type='text' class='form-control' name='a' value='$rows[nama]' readonly='on'></td></tr>
                    <tr><th width='120px' scope='row'>Nomor KTP</th>  <td><input type='text' class='form-control' name='a' value='$rows[ktp]' readonly='on'></td></tr>
                    <tr><th width='120px' scope='row'>Pekerjaan</th>  <td><input type='text' class='form-control' name='a' value='$rows[pekerjaan]' readonly='on'></td></tr>
                    <tr><th width='120px' scope='row'>Kontak Person</th>   <td><input type='text' class='form-control' name='c' value='$rows[hp]' readonly='on'></td></tr>
                    <tr><th width='120px' scope='row'>Alamat</th>   <td><input type='text' class='form-control' name='d' value='$rows[alamat]' readonly='on'></td></tr>
                    <tr><th width='120px' scope='row'>Provinsi</th>   <td><input type='text' class='form-control' name='d' value='$prov[nama]' readonly='on'></td></tr>
                    <tr><th width='120px' scope='row'>Kabupaten</th>   <td><input type='text' class='form-control' name='d' value='$kab[nama]' readonly='on'></td></tr>
                    <tr><th width='120px' scope='row'>Kecamatan</th>   <td><input type='text' class='form-control' name='d' value='$kec[nama]' readonly='on'></td></tr>
                    <tr><th width='120px' scope='row'>Desa</th>   <td><input type='text' class='form-control' name='d' value='$desa[nama]' readonly='on'></td></tr>
                    <tr><th scope='row'>Status</th>                    <td><textarea class='form-control' name='f' style='height:120px'>$rows[status]</textarea></td></tr>
      
                  </tbody>
                  </table>
                </div>
              
              <div class='box-footer'>
                    <button type='submit' name='submit' class='btn btn-info'>Kirimkan Balasan</button>
                    <a href='".base_url().$this->uri->segment(1)."/izin'><button type='button' class='btn btn-default pull-right'>Kembali</button></a>
                    
                  </div>
            </div></div></div>";
            echo form_close();