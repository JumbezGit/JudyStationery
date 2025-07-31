<?php
 $date = date('d/m/Y');
 $sql = "SELECT SUM(income) FROM tbl_Stationary_Sales WHERE Calender = '$date'";
 $query = mysqli_query($conn, $sql);
 $res = mysqli_fetch_assoc($query);
 do {
   $total1 = $res['SUM(income)'];
   $res = mysqli_fetch_assoc($query);
 } while ($res);

 $sql = "SELECT SUM(Income) FROM tbl_Library_Sales WHERE Calender = '$date'";
 $query = mysqli_query($conn, $sql);
 $res = mysqli_fetch_assoc($query);
 do {
   $total2 = $res['SUM(Income)'];
   $res = mysqli_fetch_assoc($query);
 } while ($res);

 $sql = "SELECT SUM(Income) FROM tbl_Snacks_Sales WHERE Calender = '$date'";
 $query = mysqli_query($conn, $sql);
 $res = mysqli_fetch_assoc($query);
 do {
   $total3 = $res['SUM(Income)'];
   $res = mysqli_fetch_assoc($query);
 } while ($res);

 $sql = "SELECT SUM(income) FROM tbl_services_sales WHERE Calender = '$date' AND id ='$id' ";
 $query = mysqli_query($conn, $sql);
 $res = mysqli_fetch_assoc($query);
 do {
   $total4 = $res['SUM(income)'];
   $res = mysqli_fetch_assoc($query);
 } while ($res);

$A = ($total1/10000)*100;
$B = ($total2/10000)*100;
$C = ($total3/10000)*100;
$D = ($total4/10000)*100;

?>
<script>
    const ctx = document.getElementById('myChart1');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Stationary', 'Library', 'Snacks', 'Services'],
            datasets: [{
                label: 'Judy Stationary',
                data: [<?php echo $A ?>, <?php echo $B ?>, <?php echo $C ?>, <?php echo $D ?>],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(255, 129, 3, 0.2)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                ],
                borderColor: [
                    '#fff',
                    '#fff',
                    '#fff',
                    '#fff',
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    const ctx2 = document.getElementById('myChart2');
    new Chart(ctx2, {
        type: 'pie',
        data: {
            labels: ['Stationary', 'Library', 'Snacks', 'Services'],
            datasets: [{
                label: 'Judy Stationary',
                data: [<?php echo $A ?>, <?php echo $B ?>, <?php echo $C ?>, <?php echo $D ?>],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                ],
                borderColor: [
                    '#fff',
                    '#fff',
                    '#fff',
                    '#fff',
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>