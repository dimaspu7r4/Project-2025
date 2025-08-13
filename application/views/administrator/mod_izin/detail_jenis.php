<?php 
    echo "<div class='col-md-12'>
              <div class='box box-info'>
                <div class='box-header with-border'>
                  <h3 class='box-title'>Tambah Info</h3>
                </div>
              <div class='box-body'>";
              $attributes = array('class'=>'form-horizontal','role'=>'form');
              echo form_open_multipart($this->uri->segment(1).'/detail_jenisizin',$attributes); 
          echo "<div class='col-md-12'>
                  <table class='table table-condensed table-bordered'>
                  <tbody>
                    <input type='hidden' name='id' value='$rows[id_jenis]'>
                    <tr><th scope='row'>Judul </th>                     <td><input type='text' class='form-control' name='a'></td></tr>
                    <tr><th scope='row'>Keterangan </th>                     <td><input type='text' class='form-control' name='b'></td></tr>
                    <tr><th scope='row'>Link </th>                     <td><input type='text' class='form-control' name='c'></td></tr>
                  </tbody>
                  </table>
                </div>
              
              <div class='box-footer'>
                    <button type='submit' name='submit' class='btn btn-info'>Tambahkan</button>
                    <a href='".base_url().$this->uri->segment(1)."/jenisizin'><button type='button' class='btn btn-default pull-right'>Kembali</button></a>
                    
                  </div>
            </div></div></div>";
            echo form_close();
?>
            <div class="col-xs-12">  
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">Jenis Perizinan <?php echo"$rows[nama]"; ?></h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table id="" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th style='width:20px'>No</th>
                        <th>Judul</th>
                        <th>Link</th>
                        <th>Keterangan</th>
                        <th style='width:70px'>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                  <?php 
                          $idasd = $this->uri->segment(3);

                    $no = 1;
                    $sadasdasdasd = $this->db->query("SELECT * FROM detail_jenis where id_jenis = '$idasd' "); 

                     foreach ($sadasdasdasd->result_array() as $rooo) {
                    echo "<tr><td>$no</td>
                              <td>$rooo[nama]</td>
                              <td>$rooo[keterangan]</td>
                              <td>$rooo[link]</td>
                              <td><center>
                                <a class='btn btn-danger btn-xs' title='Delete Data' href='".base_url().$this->uri->segment(1)."/delete_detailjenisizin/$rooo[id_detail]/$idasd' onclick=\"return confirm('Apa anda yakin untuk hapus Data ini?')\"><span class='glyphicon glyphicon-remove'></span></a>
                              </center></td>
                          </tr>";
                      $no++;
                    }
                  ?>
                  </tbody>
                </table>
              </div>