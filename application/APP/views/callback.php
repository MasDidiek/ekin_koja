<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
  	<script type="text/javascript" src="<?php echo base_url();?>appinclude/jquery.min.js"></script>
</head>

<body>

<div id="info-call">data call</div>

test
</body>
</html>

<script>
$(document).ready(function(e) {
   // alert("tte");
   
     document.addEventListener("DOMContentLoaded", function() {
             // Daftarkan callback untuk even ’channelCreated’
                 Obelisk.channelCreated.connect(function(uniqueId, channel) {
                 // Tampilkan info Telepon ke console
                console.log(uniqueId + "\n" + channel);

                $("#info-call").html(uniqueId);


                });
          });
});

</script>
