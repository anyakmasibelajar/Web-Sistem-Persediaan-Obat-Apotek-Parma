<?php  
if ($_GET['form']=='add') { ?> 
  <section class="content-header">
    <h1><i class="fa fa-edit icon-title"></i> Input Obat</h1>
    <ol class="breadcrumb">
      <li><a href="?module=beranda"><i class="fa fa-home"></i> Beranda </a></li>
      <li><a href="?module=obat"> Obat </a></li>
      <li class="active"> Tambah </li>
    </ol>
  </section>

  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="box box-primary">
          <form role="form" class="form-horizontal" action="modules/obat/proses.php?act=insert" method="POST" onsubmit="return validateNamaObat()">
            <div class="box-body">
              <?php  
              $query_id = mysqli_query($mysqli, "SELECT RIGHT(kode_obat,6) as kode FROM is_obat ORDER BY kode_obat DESC LIMIT 1")
                                                or die('Ada kesalahan pada query tampil kode_obat : '.mysqli_error($mysqli));

              $count = mysqli_num_rows($query_id);
              if ($count <> 0) {
                  $data_id = mysqli_fetch_assoc($query_id);
                  $kode    = $data_id['kode']+1;
              } else {
                  $kode = 1;
              }
              $buat_id   = str_pad($kode, 6, "0", STR_PAD_LEFT);
              $kode_obat = "B$buat_id";
              ?>

              <div class="form-group">
                <label class="col-sm-2 control-label">Kode Obat</label>
                <div class="col-sm-5">
                  <input type="text" class="form-control" name="kode_obat" value="<?php echo $kode_obat; ?>" readonly required>
                </div>
              </div>

              <!-- VALIDASI NAMA OBAT -->
              <div class="form-group">
                <label class="col-sm-2 control-label">Nama Obat</label>
                <div class="col-sm-5">
                  <input type="text" class="form-control" id="nama_obat" name="nama_obat" autocomplete="off" maxlength="60" required>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Harga Beli</label>
                <div class="col-sm-5">
                  <div class="input-group">
                    <span class="input-group-addon">Rp.</span>
                    <input type="text" class="form-control" id="harga_beli" name="harga_beli" autocomplete="off" onKeyPress="return goodchars(event,'0123456789',this)" required>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Harga Jual</label>
                <div class="col-sm-5">
                  <div class="input-group">
                    <span class="input-group-addon">Rp.</span>
                    <input type="text" class="form-control" id="harga_jual" name="harga_jual" autocomplete="off" onKeyPress="return goodchars(event,'0123456789',this)" required>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Satuan</label>
                <div class="col-sm-5">
                  <select class="chosen-select" name="satuan" data-placeholder="-- Pilih --" autocomplete="off" required>
                    <option value=""></option>
                    <option value="Botol">Botol</option>
                    <option value="Box">Box</option>
                    <option value="Kotak">Kotak</option>
                    <option value="Strip">Strip</option>
                    <option value="Tube">Tube</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="box-footer">
              <div class="form-group">
                <div class="col-sm-offset-2 col-sm-10">
                  <input type="submit" class="btn btn-primary btn-submit" name="simpan" value="Simpan">
                  <a href="?module=obat" class="btn btn-default btn-reset">Batal</a>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- SCRIPT VALIDASI -->
  <script>
  function validateNamaObat() {
      var nama = document.getElementById("nama_obat").value.trim();

      // minimal 4 karakter
      if (nama.length < 4) {
          alert("Nama obat minimal harus 4 karakter.");
          return false;
      }

      // maksimal 50 karakter (sudah ada maxlength juga)
      if (nama.length > 50) {
          alert("Nama obat tidak boleh lebih dari 50 karakter.");
          return false;
      }

      // hanya boleh huruf, angka, dan spasi (tanpa simbol)
      var regex = /^[A-Za-z0-9\s]+$/;
      if (!regex.test(nama)) {
          alert("Nama obat hanya boleh berisi campuran huruf, angka, dan spasi (tanpa simbol).");
          return false;
      }

      // tidak boleh angka semua
      if (/^[0-9]+$/.test(nama)) {
          alert("Nama obat tidak boleh berupa angka saja.");
          return false;
      }

      return true;
  }
  </script>

<?php } ?>