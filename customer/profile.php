<?php
session_start();
include("../admin/config/connect.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include("./includes/header.php");

$user_id = $_SESSION['user_id'];


$query = "
    SELECT 
        u.id, 
        u.name, 
        u.email, 
        u.phone, 
        u.profile_image, 
        u.created_at,
        c.address, 
        c.city, 
        c.state, 
        c.postal_code, 
        c.country
    FROM users u
    LEFT JOIN customers c 
        ON u.phone = c.phone
    WHERE u.id = '$user_id'
    LIMIT 1
";

$result = mysqli_query($con, $query) or die("Query Failed: " . mysqli_error($con));

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);

    if (!empty($user['profile_image']) && file_exists("../uploads/" . $user['profile_image'])) {
        $avatar = "../uploads/" . $user['profile_image'];
    } else {
        $avatar = "https://ui-avatars.com/api/?name=" . urlencode($user['name']) . "&background=random&color=fff&size=128";
    }
} else {
    echo "<script>alert('User not found!'); window.location='login.php';</script>";
    exit();
}
?>

<div class="profile-page py-5 w-100">
    <div class="container">
        <h4>Profile</h4>
        <div class="row flex space-between mt-2">

            <div class="col-left flex">
                <img src="<?= $avatar ?>" alt="Profile" width="120" height="120" class="rounded-circle">
                <div class="user-data">
                    <h5><i class="fas fa-user mr-1"></i> <?= $user['name'] ?></h5>
                    <h6 class="join-date my-1"><i class="fas fa-calendar-alt mr-1"></i>
                        Joined <?= date("d M Y", strtotime($user['created_at'])) ?>
                    </h6>
                    <h6 class="phone"><i class="fas fa-phone-alt mr-1"></i> <?= $user['phone'] ?></h6>
                    <h6 class="email mt-1"><i class="fas fa-envelope mr-1"></i> <?= $user['email'] ?></h6>
                </div>
            </div>

            <div class="col-right">
                <h5>Default Address</h5>
                <div class="address">
                    <strong>Address:</strong>
                    <p>
                        <?= $user['address']?><br>
                        <?= $user['city'] ? $user['city'] : '' ?>
                        <?= $user['state'] ? ', ' . $user['state'] : '' ?><br>
                        <?= $user['postal_code'] ? $user['postal_code'] : '' ?><br>
                        <?= $user['country'] ? $user['country'] : '' ?>
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include("./includes/footer.php"); ?>