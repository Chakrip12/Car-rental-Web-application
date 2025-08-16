<?php 
session_start();
require 'connection.php';
$conn = Connect();

function GetImageExtension($imagetype) {
    if(empty($imagetype)) return false;
    
    switch($imagetype) {
        case 'image/bmp': return '.bmp';
        case 'image/gif': return '.gif';
        case 'image/jpeg': return '.jpg';
        case 'image/png': return '.png';
        default: return false;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $car_name = $conn->real_escape_string($_POST['car_name']);
    $car_nameplate = $conn->real_escape_string($_POST['car_nameplate']);
    $ac_price = $conn->real_escape_string($_POST['ac_price']);
    $non_ac_price = $conn->real_escape_string($_POST['non_ac_price']);
    $ac_price_per_day = $conn->real_escape_string($_POST['ac_price_per_day']);
    $non_ac_price_per_day = $conn->real_escape_string($_POST['non_ac_price_per_day']);
    $car_availability = "yes";

    // Check if the vehicle already exists
    $checkQuery = "SELECT * FROM cars WHERE car_nameplate = '$car_nameplate'";
    $checkResult = $conn->query($checkQuery);

    if ($checkResult->num_rows > 0) {
        echo "<div class='container'>
                <div class='jumbotron' style='text-align: center;'>
                    <h3>Vehicle with the same number plate already exists!</h3>
                    <br><br>
                    <a href='entercar.php' class='btn btn-default'>Go Back</a>
                </div>
              </div>";
    } else {
        // Handle Image Upload
        $target_path = null;
        if (!empty($_FILES["uploadedimage"]["name"])) {
            $file_name = $_FILES["uploadedimage"]["name"];
            $temp_name = $_FILES["uploadedimage"]["tmp_name"];
            $imgtype = $_FILES["uploadedimage"]["type"];
            $ext = GetImageExtension($imgtype);
            $imagename = uniqid() . $ext;
            $target_path = "assets/img/cars/" . $imagename;

            if (!move_uploaded_file($temp_name, $target_path)) {
                $target_path = null; // Reset in case of failure
            }
        }

        // Insert Data
        $query = "INSERT INTO cars (car_name, car_nameplate, car_img, ac_price, non_ac_price, ac_price_per_day, non_ac_price_per_day, car_availability) 
                  VALUES ('$car_name', '$car_nameplate', '$target_path', '$ac_price', '$non_ac_price', '$ac_price_per_day', '$non_ac_price_per_day', '$car_availability')";

        if ($conn->query($query) === TRUE) {
            $car_id = $conn->insert_id;

            $query2 = "INSERT INTO clientcars (car_id, client_username) VALUES ('$car_id', '{$_SESSION['login_client']}')";
            $conn->query($query2);

            header("Location: entercar.php"); // Redirect to prevent form resubmission
        } else {
            echo "<div class='container'>
                    <div class='jumbotron' style='text-align: center;'>
                        <h3>Error: " . $conn->error . "</h3>
                        <br><br>
                        <a href='entercar.php' class='btn btn-default'>Go Back</a>
                    </div>
                  </div>";
        }
    }
    $conn->close();
}
?>
