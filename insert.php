
<style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0px;
            background-color: #f4f4f4;
        }
        h3 {
            text-align: center;
        }
        table {
            width: 100%;
            max-width: 800px;
            margin: auto;
            border-collapse: collapse;
            background: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        td {
            padding: 10px;
            text-align: left;
        }
        input[type="text"] {
            padding: 10px;
            width: calc(100% - 22px);
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            padding: 10px 15px;
            background-color: #5cb85c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }
        input[type="submit"]:hover {
            background-color: #4cae4c;
        }
    </style>
<h3>Add train details</h3>
<table>
<form name="form1" method="post" action="insert.php">
  <tr><td>Train number: </td>
    <td><input type="text" name="tn"></td>
    <td><label>train name :</td>
    <td><input type="text" name="tm"></td></tr>
    <tr><td>Source:</td>
    <td><input type="text" name="se"></td>
   <td>destination</td>
    <td><input type="text" name="cl"></td></tr>
    <tr><td>departure time:</td>
    <td><input type="text" name="so"></td>
    <td>Arrival Timen:</td>
    <td><input type="text" name="des"></td></tr>
    <tr><td>duration :</td>
    <td><input type="text" name="dep"></td>
    <td>price:</td>
    <td><input type="text" name="arr"></td></tr>
    <td><input type="submit" name="insert" value="Add Details"></td></tr>
</form>
</table>
<?php
include("connect.php");
if(isset($_REQUEST['insert']))
{
    
$Train_number=$_REQUEST['tn'];
$Train_name=$_REQUEST['tm'];
$source=$_REQUEST['se'];
$destination=$_REQUEST['cl'];
$departure_time=$_REQUEST['so'];
$arrival_time=$_REQUEST['des'];
$duration=$_REQUEST['dep'];
$price=$_POST['arr'];

$q="INSERT INTO trains (train_number, train_name, source, destination, departure_time, arrival_time, duration, price) VALUES 
          ('".$Train_number."', 
           '".$Train_name."', 
           '".$source."', 
           '".$destination."', 
           '".$departure_time."', 
           '".$arrival_time."', 
           '".$duration."', 
           '".$price."')";
                                     							   
mysqli_query($conn, $q) or exit(mysqli_error($conn));
if(mysqli_affected_rows($conn)>0)  
{
echo "<h1>recode inserted successfully</h1>";
include("Display.php");
}
else
{
echo "<h1>recode is not inserted </h1>";
}
}
?>