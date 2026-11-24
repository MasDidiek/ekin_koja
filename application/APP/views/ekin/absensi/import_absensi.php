<!DOCTYPE html>


<html>


  <head>


      <?php $this->load->view('ekin/master/meta');?>

<body>

                  <?php echo form_open_multipart(EKIN.'absensi/do_import_absensi');
echo form_fieldset('IMPORT FILE');
?>
	  <label>Upload file (*.xls) : </label>  
                      <input name="importAbsen" type="file"><br>
                           <br>
                        

                        <button type="submit" id="clickme">
                           &nbsp; Import
                        </button>
  					<?php
						echo form_fieldset_close();
						echo form_close();


					?>

    </div>



  </body>


</html>


