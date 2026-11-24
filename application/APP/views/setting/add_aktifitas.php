<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>


<style>

.form
{
	width:500px;
	border:1px solid #CCC;
	padding:20px;
}

.form-control
{
	width:90%;
	padding:5px;
}
</style>
<body>

<div class="form">
  <h3>Insert New Aktifitas</h3>
 
         <form method="post" name="add_kegiatan" action="<?php echo EKIN;?>setting_aktifitas/insert_kegiatan">
            <p>
        <div class="form-group">
             <label>Nama Aktifitas</label>
             <div class="form-line">
                     <input type="text" name="nama"  class="form-control" required id="nama_kegiatan">
            </div>
        </div>
        <div class="form-group">
             <label>Satuan</label>
             <div class="form-line">
                     <input type="text" name="satuan"  style="width:100px"  class="form-control" required id="satuan">
            </div>
        </div>
        <div class="form-group">
             <label>Waktu (<small>menit</small>)</label>
                <div class="form-line">
             <input type="text" name="waktu" class="form-control" style="width:80px" value="0" id="waktu">
             </div>
        </div>
                 <button type="submit" class="btn btn-success waves-effect" id="simpan" style="margin-right:10px">SIMPAN</button>
        <a href="<?php echo EKIN;?>setting_aktifitas/index"  class="btn btn-danger">Batal</a>
        </p>

        </form>
    </div>
</body>
</html>
