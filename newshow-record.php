<?php 

$mysqli = new mysqli("localhost","certshre_school_new","8hNl&#VXKB^h","certshre_school_news");

$sql="SELECT * FROM contact_form ORDER BY id  DESC";
$result=mysqli_query($mysqli,$sql);

$finaldata=array();

while($data=mysqli_fetch_assoc($result))
{
	$finaldata[]=$data;
}

if(isset($_POST['export']))
{
	$filename = "data".date('Ymdhis') . ".xls";			
	header("Content-Type: application/vnd.ms-excel");
	header("Content-Disposition: attachment; filename=\"$filename\"");
	
	$firstrow=false;
	foreach($finaldata as $data)
	{
		if(!$firstrow)
		{
			echo implode("\t",array_keys($data))."\n";
			$firstrow=true;
		}
		
		echo implode("\t",array_values($data))."\n";
		
	}
	
	exit;
	
}


?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SRS Global School</title>
    <link rel="shortcut icon" href="../images/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
  </head>

  <style>
table,th, td {
  border: 1px solid black;
  border-collapse: collapse;
}
</style>

  <body>
    
<div class="container-fluid py-2">
    <h2>Export Data to excel</h2>
       
<form method="post">
<input type="submit" class="btn btn-success" name="export" value="Export to Excel">
</form>
    <h3 style="background-color:#2980b9" class="text-end fw-bold text-light p-4"><a href="https://www.srsglobalschool.com"><img src="https://www.srsglobalschool.com/images/logo.png" class="float-start" style="margin-top:-1%" width="200"></a>SRS Global School</h3>
        <table class="table table-hover table-striped table-hover" id="myTable" style="width:100%">
                    <thead>
                    
                        <tr style="background-color:yellow; color:#fff">
                            <th>SR No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Message</th>
                            <th>Date Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $mysqli = new mysqli("localhost","certshre_school_new","8hNl&#VXKB^h","certshre_school_news");
                            $select_query = "SELECT * FROM contact_form ORDER BY id  DESC";
                            $select_query_run = mySqli_query($mysqli, $select_query);

                                if($select_query_run)
                                    {
                                        while($row=mysqli_fetch_assoc($select_query_run))
                                        {
                                            $id = $row['id'];
                                            $name = $row['name'];
                                            $email = $row['email'];
                                            $mobile = $row['mobile'];
                                            $message = $row['message'];
                                            $created_at = $row['created_at'];
											
                                            echo '<tr>
                                                    <td>'.$id.'</td>
                                                    <td>'.$name.'</td>
                                                    <td>'.$email.'</td>
                                                    <td>'.$mobile.'</td>
                                                    <td>'.$message.'</td>
                                                    <td>'.$created_at.'</td>
                                                    </tr>';
                                        }
                                        
                                    }

                                else
                                    {
                                        echo "Faild";
                                    }
                        ?>
                    </tbody>
                </table>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="//cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    <script>
    let table = new DataTable('#myTable');
    </script>
  </body>
</html>

