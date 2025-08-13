            <div class="col-xs-12">  
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">Permohonan</h3>
                  <a class='pull-right btn btn-primary btn-sm' href='<?php echo base_url().$this->uri->segment(1); ?>/tambah_izin'>Tambahkan Data</a>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th style='width:20px'>No</th>
                        <th>Permohonan</th>
                        <th>KTP</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>HP</th>
                        <th>Tanggal</th>
                        <th style='width:70px'>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                  <?php 
                    $no = 1;
                    foreach ($record as $row){
                    echo "<tr><td>$no</td>
                              <td>$row[permohonan]</td>
                              <td>$row[ktp]</td>
                              <td>$row[nama]</td>
                              <td>$row[alamat]</td>
                              <td>$row[hp]</td>
                              <td>".tgl_indo($row['tanggal'])."</td>
                              <td><center>
                                   <a class='btn btn-success btn-xs' title='detail izin' href='".base_url().$this->uri->segment(1)."/detail_izin/$row[id_permohonan]'><span class='glyphicon glyphicon-send'></span></a>

                                <a class='btn btn-danger btn-xs' title='Delete Data' href='".base_url().$this->uri->segment(1)."/delete_izin/$row[id_permohonan]' onclick=\"return confirm('Apa anda yakin untuk hapus Data ini?')\"><span class='glyphicon glyphicon-remove'></span></a>
                              </center></td>
                          </tr>";
                      $no++;
                    }
                  ?>
                  </tbody>
                </table>
              </div>