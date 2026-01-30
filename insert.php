<?php


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "BookNow";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    $name = isset($_POST['name']) ? mysqli_real_escape_string($conn, $_POST['name']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $telephone = isset($_POST['telephone']) ? mysqli_real_escape_string($conn, $_POST['telephone']) : '';
    $city = isset($_POST['city']) ? mysqli_real_escape_string($conn, $_POST['city']) : '';
    $inquiry = isset($_POST['inquiry']) ? mysqli_real_escape_string($conn, $_POST['inquiry']) : '';
    $date = isset($_POST['date']) ? mysqli_real_escape_string($conn, $_POST['date']) : '';
    $comment = isset($_POST['comment']) ? mysqli_real_escape_string($conn, $_POST['comment']) : '';


    $contact_string = "";
    if (isset($_POST['contact']) && is_array($_POST['contact'])) {
        $contact_string = implode(", ", $_POST['contact']);
    }


    $sql = "INSERT INTO booking (`Full Name`, `Email`, `Phone Number`, `City`, `Inquiry Type`, `Date`, `Contact`, `Comment`)
            VALUES ('$name', '$email', '$telephone', '$city', '$inquiry', '$date', '$contact_string', '$comment')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('One record added successfully!');
            window.location.href='BookNow.php'; 
          </script>";
    } else {
        echo "SQL Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>