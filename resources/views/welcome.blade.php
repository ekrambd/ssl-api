<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ticket Booked Successfully</title>

    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Font Awesome (optional for icon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            background: #f4f6f9;
        }
        .success-card {
            margin-top: 80px;
        }
        .success-icon {
            font-size: 70px;
            color: #28a745;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card success-card text-center shadow">
                <div class="card-body">
                    <i class="fas fa-check-circle success-icon mb-3"></i>

                    <h3 class="text-success">Ticket Booked Successfully!</h3>
                    <p class="text-muted">
                        Thank you for your booking. Your ticket has been confirmed.
                    </p>

                    <hr>

                    <p><strong>Order ID:</strong> #{{$order_id}}</p>
                    <p><strong>Event:</strong> {{$company}} Ticket Show</p>
                    <p><strong>Date:</strong> {{$newDate}}</p>

                    <hr>

                    <p class="text-info">
                        Redirecting in <strong><span id="countdown">5</span></strong> seconds...
                    </p>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    $(document).ready(function () {
        var seconds = 5;

        var countdown = setInterval(function () {
            seconds--;
            $("#countdown").text(seconds);

            if (seconds <= 0) {
                clearInterval(countdown);
                //window.location.href = "index.php"; // change redirect URL
            }
        }, 1000);
    });
</script>

</body>
</html>
