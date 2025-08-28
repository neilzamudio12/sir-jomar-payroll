<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Employee Payslip</h4>
        </div>
        <div class="card-body">
           <?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $fullname = htmlspecialchars($_POST['fullname']);
    $totalDays = (float) htmlspecialchars($_POST['totalDays']);
    $dailyRate = (float) htmlspecialchars($_POST['dailyRate']);
    $cash = (float) htmlspecialchars($_POST['cash']);

    
    $grossPay = $totalDays * $dailyRate;
    $tax = $grossPay * 0.02;         
    $SSS = $grossPay * 0.015;        
    $pagibig = 50;
    $cashadvance = 200;
    $total_Deductions = $tax + $SSS + $pagibig + $cashadvance; 

    
    $netPay = $grossPay - $total_Deductions;

} else {
    echo "<div class='alert alert-danger'>No data received.</div>";
    exit();
}
?>




            <p class="lead">Here are the details you submitted:</p>
           
            <ul class="list-group">
                <li class="list-group-item"><strong>Employee Name:</strong> <?php echo $fullname; ?> </li>
                <li class="list-group-item"><strong>Total Days Worked:</strong> <?php echo "P$totalDays";?> </li>
                <li class="list-group-item"><strong>Daily Rate:</strong> <?=$dailyRate;?> </li>
                <li class="list-group-item"><strong>Gross Pay:</strong> <?=$grossPay;?> </li>
                <li class="list-group-item"><strong>Tax(2%):</strong> <?=$tax;?> </li>
                <li class="list-group-item"><strong>SSS(1.5%):</strong> <?=$SSS;?> </li>
                <li class="list-group-item"><strong>Pag-big:</strong> <?=$pagibig;?> </li>
                <li class="list-group-item"><strong>Cash Advance:</strong> <?=$cashadvance;?> </li>
                <li class="list-group-item"><strong>Total Deductions:</strong> <?=$total_Deductions;?> </li>
                <li class="list-group-item"><strong>Total Net Pay:</strong> <?=$netPay;?> </li>

            </ul>

            <div class="mt-4">
                <a href="payroll.php" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>