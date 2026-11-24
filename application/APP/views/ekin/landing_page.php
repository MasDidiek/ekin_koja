<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Login Form</title>
      <style> 

			* { -webkit-box-sizing:border-box; -moz-box-sizing:border-box; -ms-box-sizing:border-box; -o-box-sizing:border-box; box-sizing:border-box}
			html { width: 100%; height:100%; overflow:hidden; }
			body { 
				width: 100%;
				height:100%;
				font-family: 'Open Sans', sans-serif;
				background:#65899d;

			}

			.option
			{
				width: 400px;
				height: 220px;
				padding: 20px;
				background: #FFF;
				margin: 10px;
				border-radius: 8px;
				font-size: 25px;
				color: #233D90;
				float: left;
				 box-shadow: 1px 2px 4px rgba(0, 0, 0, .5);
			}

			.option:hover
			{
				  box-shadow: 0 15px 20px rgba(0, 0, 0, 0.3); 
			}

			.image
			{
				width: 100px;
				height: auto;
				bottom:0;
				position: relative;
				margin-top: 20px;
			}
			.button
			{
				 background-color: #4CAF50; /* Green */
			    border: none;
			    color: white;
			    padding: 15px 32px;
			    text-align: center;
			    text-decoration: none;
			    display: inline-block;
			    font-size: 16px;
			    margin-top: 20px;
			    border-radius: 3px;
			}
			.button:hover
			{
				background-color: #1fab24;
			}
		</style>
</head>
<body>

  <div style="width:60%; height:400px; margin:10% auto; text-align: center;">	
    <div class="option">
    	 CRM for BCA <br>

    	 <a href="<?php echo base_url();?>Welcome/login/1" class="button">
    	 	 Masuk
    	 </a>	

    	 <div class="image">
	 	
    	 	 <img src="<?php echo base_url();?>assets/images/bca.jpg" width="100">
    	 </div>
       
    </div>

      <div class="option">
    	 CRM for BRI
			<br>
			 <a href="<?php echo base_url();?>crm_bri/Welcome/login" class="button">
    	 	 Masuk
    	 </a>	
    	  <div class="image" style="margin-top: 2px;">
    	  <img src="<?php echo base_url();?>assets/images/bri.jpg" width="100">
    	</div>
    </div>

</div>



</body>
  

</html>

