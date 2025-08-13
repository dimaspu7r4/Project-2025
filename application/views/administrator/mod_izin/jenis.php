            <div class="col-xs-12">  
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">Jenis Perizinan</h3>
                  <a class='pull-right btn btn-primary btn-sm' href='<?php echo base_url().$this->uri->segment(1); ?>/tambah_jenisizin'>Tambahkan Data</a>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th style='width:20px'>No</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th style='width:70px'>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                  <?php 
                    $no = 1;
                    foreach ($record as $row){
                      if ($row[status] == 'A')
                      {
                        $status = "Aktif";
                      } else {
                        $status = "Non - Aktif";
                      }
                    echo "<tr><td>$no</td>
                              <td>$row[nama]</td>
                              <td>$status</td>
                              <td><center>
                                   <a class='btn btn-warning btn-xs' title='detail izin' href='".base_url().$this->uri->segment(1)."/detail_jenisizin/$row[id_jenis]'><span class='glyphicon glyphicon-file'></span></a>
                                <a class='btn btn-success btn-xs' title='Edit Data' href='".base_url().$this->uri->segment(1)."/edit_jenisizin/$row[id_jenis]'><span class='glyphicon glyphicon-edit'></span></a>

                                <a class='btn btn-danger btn-xs' title='Delete Data' href='".base_url().$this->uri->segment(1)."/delete_jenisizin/$row[id_jenis]' onclick=\"return confirm('Apa anda yakin untuk hapus Data ini?')\"><span class='glyphicon glyphicon-remove'></span></a>
                              </center></td>
                          </tr>";
                      $no++;
                    }
                  ?>
                  </tbody>
                </table>
              </div>