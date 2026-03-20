<?php
require_once '../db/dbconfig.php';
session_start();

if (!isset($_SESSION['isLogged']) || $_SESSION['isLogged'] != true) {
    header('Location: ../');
}
$status = '';
// Check if the form is submitted using POST method
if (
    $_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["name"]) &&
    isset($_POST["email"]) &&
    isset($_POST["cnic"]) &&
    isset($_POST["phoneNumber"]) &&
    isset($_POST["country"]) &&
    isset($_POST["city"]) &&
    isset($_POST["address"])
) {
    // Retrieve form data
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $cnic = htmlspecialchars($_POST["cnic"]);
    $gender = $_SESSION['gender'];
    $country = htmlspecialchars($_POST["country"]);
    $city = htmlspecialchars($_POST["city"]);
    $address = htmlspecialchars($_POST["address"]);
    $phoneNumber = htmlspecialchars($_POST["phoneNumber"]);
    // $password = htmlspecialchars($_POST["password"]);

    try {
        // Use the $pdo connection from dbconfig.php
        $stmt = $pdo->prepare("UPDATE users SET name=?, cnic=?, gender=?, country=?, city=?, address=?, phoneNumber=?, email=? WHERE email=?");
        $stmt->execute([$name, $cnic, $gender, $country, $city, $address, $phoneNumber, $email, $_SESSION['email']]);

        // Check if any rows were affected (an update occurred)
        if ($stmt->rowCount() > 0) {
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $_SESSION['cnic'] = $cnic;
            $_SESSION['gender'] = $gender;
            $_SESSION['country'] = $country;
            $_SESSION['city'] = $city;
            $_SESSION['address'] = $address;
            $_SESSION['phoneNumber'] = $phoneNumber;

            $status = 'success';
        } else {
            $status = 'notFound';
            echo "notFound";
            // Handle the case where the user with the given email doesn't exist
        }
    } catch (PDOException $e) {
        $status = 'error';
        // Handle the database error
        echo $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />

    <title>Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style type="text/css">
        body {
            background: #f7f7ff;
            margin-top: 20px;
        }

        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #fff;
            background-clip: border-box;
            border: 0 solid transparent;
            border-radius: 0.25rem;
            margin-bottom: 1.5rem;
            /* box-shadow: 0 2px 6px 0 rgb(218 218 253 / 65%), */
            /* 0 2px 6px 0 rgb(206 206 238 / 54%); */
            box-shadow: 0px 0px 2px rgb(0 0 0 / 22%),
                inset 0px 0px 53px rgb(255 255 255 / 53%),
                inset 0px 0px 12px rgb(0 0 0 / 44%);
            border-radius: 19px;
            padding: 15px;
        }

        .uploadBtn {
            margin-bottom: 2px;
        }

        .passCol,
        .phoneCol,
        .emailCol {
            display: flex;
        }

        .passCol a,
        .phoneCol a,
        .emailCol a {
            margin-left: 6px;
        }

        .submitCol {
            display: flex;
            flex-direction: column;
            margin-top: 1.5rem;
        }

        .col-lg-8 hr {
            margin-bottom: 2.5rem;
        }

        .me-2 {
            margin-right: 0.5rem !important;
        }
    </style>
</head>

<body>
    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
        </symbol>
        <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
        </symbol>
        <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
        </symbol>
    </svg>
    <div class="container">
        <div class="main-body">
            <div class="row">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex flex-column align-items-center text-center">
                                <img src="https://bootdey.com/img/Content/avatar/avatar6.png" alt="Admin" class="rounded-circle p-1 bg-primary" width="110" />
                                <div class="mt-3">
                                    <h4><?php echo $_SESSION['name']; ?></h4>
                                    <!-- <p class="text-secondary mb-1">USER</p>
                  <button class="btn btn-primary uploadBtn">Upload Profile</button>
                  <button class="btn btn-outline-primary">Remove Profile</button> -->
                                </div>
                            </div>
                            <hr class="my-4" />
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                    <h4 class="mb-0">Package Details</h4>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                    <h6 class="mb-0">Package Type</h6>
                                    <span class="text-secondary">8/MBPs</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                    <h6 class="mb-0">Subscribe Date</h6>
                                    <span class="text-secondary">23 March 2023</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                    <h6 class="mb-0">Expiry Date</h6>
                                    <span class="text-secondary">23 April 2023</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                    <h6 class="mb-0">Bill Status</h6>
                                    <span class="text-secondary">Paid</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card">
                        <form action="./index.php" method="post">
                            <div class="card-body">
                                <h1>User Profile</h1>
                                <hr>
                                <?php if ($status == 'notFound' || $status == 'error') { ?>
                                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                                            <use xlink:href="#exclamation-triangle-fill" />
                                        </svg>
                                        <div>
                                            Oops! Something Went Wrong.
                                        </div>
                                    </div>
                                <?php } ?>
                                <?php if ($status == 'success') { ?>
                                    <div class="alert alert-success d-flex align-items-center" role="alert">
                                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
                                            <use xlink:href="#check-circle-fill" />
                                        </svg>
                                        <div>
                                            Updated Successfully!
                                        </div>
                                    </div>
                                <?php } ?>

                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Full Name</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="<?php echo $_SESSION['name']; ?>" name="name" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Email</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary emailCol">
                                        <input type="text" class="form-control" value="<?php echo $_SESSION['email']; ?>" data-toggle="popover" title="title" data-content="Message" name="email" />
                                        <a class="btn btn-primary" href="/user/profile/email/verify">Verified</a>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Phone</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary phoneCol">
                                        <input type="text" class="form-control" value="<?php echo $_SESSION['phoneNumber']; ?>" name="phoneNumber" />
                                        <a class="btn btn-primary" href="/user/profile/phone/verify">Verify</a>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">CNIC</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="<?php echo $_SESSION['cnic']; ?>" name="cnic" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Country</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="<?php echo $_SESSION['country']; ?>" name="country" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Address</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="<?php echo $_SESSION['address']; ?>" name="address" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">City</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="<?php echo $_SESSION['city']; ?>" name="city" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Password</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary passCol">
                                        <input type="text" class="form-control" value="**********" readonly />
                                        <a class="btn btn-primary" href="/user/profile/change">Change</a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3"></div>
                                    <div class="col-sm-9 text-secondary submitCol">
                                        <input type="Submit" class="btn btn-primary px-4" value="Save Changes" />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('[data-toggle="popover"]').popover();
        });
    </script>
</body>

</html>