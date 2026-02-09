  <?php
require_once "connectDB.php";

session_start();
$candidateID = $_SESSION["candidateID"];

	echo"<h3><font color=black>Good Luck!!</font></h3>";
	$sql="SELECT candidateID,aptitudeMarks,personalityMarks,TechnicalMarks FROM candidatetest WHERE candidateID=$candidateID";

	$res = mysqli_query($conn, $sql);
	$totalMarks = 0;
	while ($row = $res->fetch_assoc()) 
	{
		$totalMarks = $totalMarks + $row["aptitudeMarks"] + $row["personalityMarks"] + $row["TechnicalMarks"];
		$data = ["aptitudeMarks" => $row["aptitudeMarks"], "personalityMarks" => $row["personalityMarks"], "TechnicalMarks" => $row["TechnicalMarks"] ];
		$json = json_encode($data);
	
		if($totalMarks>=25)
		{
			if($row["aptitudeMarks"]>=8 && $row["personalityMarks"]>=8 && $row["TechnicalMarks"]>=8 )
			{
				$sql2 = "update candidatetest 
						set totalMarks =  $totalMarks,
						clear = 'Yes'
						where candidateID = $candidateID";
				if(mysqli_query($conn,$sql2))
				{
					echo "<h1><font color=black>Cleared</font></h1>";
				}
				else
					echo"Error".mysqli_error($conn);
			}

		}
		else
		{
			$sql2 = "update candidatetest set totalMarks =  $totalMarks, clear = 'No' where candidateID = $candidateID";
			if(mysqli_query($conn,$sql2))
				{
					echo "<h3><font color=black>Not Cleared</font></h3>";
				}
			else
				echo"Error".mysqli_error($conn);
		}


	// header("Location: techincalTestForm.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.6.0/Chart.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <title>My Chart.js Chart</title>
</head>
<body>
  <div class="container">
    <canvas id="myChart"></canvas>
  </div>

  <script>
  	var dt = <?=$json?>;
  	// console.log(dt.aptitudeMarks);
    let myChart = document.getElementById('myChart').getContext('2d');

    // Global Options
    Chart.defaults.global.defaultFontFamily = 'Lato';
    Chart.defaults.global.defaultFontSize = 18;
    Chart.defaults.global.defaultFontColor = '#777';

    let massPopChart = new Chart(myChart, {
      type:'bar', // bar, horizontalBar, pie, line, doughnut, radar, polarArea
      data:{
        labels:['Personality Test' , 'Aptitude Test' , 'Technical Test'],
        datasets:[{
          label:'Test',
          data:[
           dt.personalityMarks,
           dt.aptitudeMarks,
           dt.TechnicalMarks,
           0,
           10          
           ],
        
          //backgroundColor:'green',
          backgroundColor:[
            'rgba(255, 99, 132, 0.6)',
            'rgba(54, 162, 235, 0.6)',
            'rgba(255, 206, 86, 0.6)',
            'rgba(75, 192, 192, 0.6)',
            'rgba(153, 102, 255, 0.6)',
            'rgba(255, 159, 64, 0.6)',
            'rgba(255, 99, 132, 0.6)'
          ],
          borderWidth:1,
          borderColor:'#777',
          hoverBorderWidth:3,
          hoverBorderColor:'#000'
        }]
      },
      options:{
        title:{
          display:true,
          text:'Result',
          fontSize:25
        },
        legend:{
          display:true,
          position:'right',
          labels:{
            fontColor:'#000'
          }
        },
        layout:{
          padding:{
            left:150,
            right:150,
            bottom:0,
            top:0
          }
        },
        tooltips:{
          enabled:true
        }
      }
    });
  </script>
</body>
</html>
