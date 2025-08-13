<?php 
    echo "<div class='col-md-12'>
              <div class='box box-info'>
                <div class='box-header with-border'>
                  <h3 class='box-title'>Tambah Info</h3>
                </div>
              <div class='box-body'>";
              $attributes = array('class'=>'form-horizontal','role'=>'form');
              echo form_open_multipart($this->uri->segment(1).'/tambah_izin',$attributes); 
          echo "<div class='col-md-12'>
                  <table class='table table-condensed table-bordered'>
                  <tbody>
                    <input type='hidden' name='id' value=''>
                    <tr><th scope='row'>KTP</th>                     <td><input type='text' class='form-control' name='a'></td></tr>
                    <tr><th scope='row'>Nama</th>                     <td><input type='text' class='form-control' name='b'></td></tr>
                    <tr><th scope='row'>Pekerjaan</th>                     <td><input type='text' class='form-control' name='c'></td></tr>
                    <tr><th scope='row'>Alamat</th>                     <td><input type='text' class='form-control' name='d'></td></tr>
                    <tr><th scope='row'>Provinsi</th>                     <td><input type='text' class='form-control' name='e'></td></tr>
                    <tr><th scope='row'>Kabupaten</th>                     <td><input type='text' class='form-control' name='f'></td></tr>
                    <tr><th scope='row'>Kecamatan</th>                     <td><input type='text' class='form-control' name='g'></td></tr>
                    <tr><th scope='row'>Desa / Kelurahan</th>                     <td><input type='text' class='form-control' name='h'></td></tr>
                    <tr><th scope='row'>HP</th>                     <td><input type='text' class='form-control' name='i'></td></tr>
                    <tr><th scope='row'>Jenis Permohonanan</th>                     <td><input type='text' class='form-control' name='permohonan'></td></tr>
                  </tbody>
                  </table>
                </div>
              
              <div class='box-footer'>
                    <button type='submit' name='submit' class='btn btn-info'>Tambahkan</button>
                    <a href='".base_url().$this->uri->segment(1)."/sekilasinfo'><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
                    
                  </div>
            </div></div></div>";
            echo form_close();
