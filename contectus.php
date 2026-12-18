<?php
include("f.php");
include("connect.php");


?>
<html>
<head>
    <title>contact us</title>
	<style>
	body {
     overflow: auto;
    }
    body::-webkit-scrollbar {
     display: none;
    }
	.centered 
	{
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
	  color: #FF0033;
	  font-size:80px;
    }
	.cn
	{
	  padding:10px;
	  margin:20px;
	  font-size:30px;
	}
	.cn1
	{
	  padding:10px;
	  margin:10px;
	  font-size:20px;
	  text-transform:capitalize;
	}
	.input
	{
	  font-size: 20px;
	  font:Verdana, Arial, Helvetica, sans-serif;
	  table-layout:fixed;
	  
	}
	.btn
	{
	  border-bottom-color:#FFFFFF;
	  background:#3333CC;
	  color:#FFFFFF;
	  font-weight:300;
	  font-size:22px;
	  border-bottom-width: thick;
	}
	</style>
</head>
<body>
  <img src="a.jpg" alt="contact" width="100%" height="100%"/>
        <div class="container">
          <div class="centered"><h3>Contact Us</h3></div>
        </div>
  <div class="container">
  <p class="cn"></p>
  </div>
</body>
<div class="cn1">
<form id="form1" name="form1" method="post" action="" onSubmit="return formvalidate()">
    <label>id:-
    <br/><br><input type="number" name="id" class="input" id="id" required/>
    </label><br>
    <label> Name:-
    <br /><br><input type="text" name="name" class="input" id="name" required/>
    </label><br>
    <label> Email:-
    <br><br><input type="text" name="email" class="input" id="email" required/>
    </label><br>
  <label>message:-
    <br/><br><textarea type="text" name="message" class="input"  id="message" required></textarea>
    </label>
    <label>
    <input type="submit"  name="send" value="Send" class="button" />
    </label>
  <?php
 //include("footer.php");
 ?>
</form>
  
  <style>
  body
  {
      
     background-color: rgb(#23223,#c3238);
  }
  .button {
    background: linear-gradient(145deg, #FF512F, #F09819); /* Gradient with vibrant colors (Orange/Red to Yellow) */
    color: white; /* White text */
    border: none; /* No border */
    border-radius: 50px; /* Full-rounded button */
    padding: 14px 36px; /* More padding for a prominent button */
    font-size: 18px; /* Large font size */
    font-weight: bold; /* Bold text */
    letter-spacing: 1.5px; /* Space between letters */
    text-transform: uppercase; /* Uppercase text */
    text-align: center; /* Center text */
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2); /* Larger shadow for more depth */
    cursor: pointer; /* Pointer on hover */
    transition: all 0.3s ease; /* Smooth transitions for hover effects */
    position: relative; /* To enable fancy hover effects */
    overflow: hidden; /* Hide the background effect on hover */
}

.button::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 300%;
    height: 300%;
    background: rgba(255, 255, 255, 0.3); /* White, translucent overlay */
    transition: all 0.75s ease; /* Smooth transition for background */
    transform: translate(-50%, -50%) scale(0); /* Start with background hidden */
    border-radius: 50%; /* Circle effect */
}

.button:hover::before {
    transform: translate(-50%, -50%) scale(1); /* Expand background on hover */
}

.button:hover {
    transform: translateY(-4px); /* Slight lift on hover */
    box-shadow: 0 12px 20px rgba(0, 0, 0, 0.3); /* Stronger shadow on hover */
}
</style>
<script>
  function formvalidate()
  {
    
    var name = document.getElementById("name").value;
    if (name === "") {
      alert("Name is required.");
      return false;
    }
	
	
 // Email validation
    var email = document.getElementById("email").value;
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      alert("Please enter a valid email address.");
      return false;
    }

    // Date validation
    var message = document.getElementById("message").value;
    if (message === "") {
      alert("Enter message ");
      return false;
    }
     
	alert("your message was send successfully!");
    return true;
  }
</script>
<?php
    if($_POST['send'])
	{
    $id  = $_POST['id'];
	  $name = $_POST['name'];
	  $email = $_POST['email'];
	  $message=$_POST['message'];

	 
	 $q = "INSERT INTO contact VALUES('$id','$name','$email','$message')";
	  
   mysqli_query($conn, $q) or exit(mysqli_error($conn));
   if(mysqli_affected_rows($conn)>0) 
	     {
	       echo "<h1>data inserted into database</h1>";
	     }
	     else
	     {
	       echo "failed";
	     }
   }
?>