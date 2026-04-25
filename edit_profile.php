<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = "";
$success = "";

$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $postcode = mysqli_real_escape_string($conn, $_POST['postcode']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $avatar_path = $user['avatar'];

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $avatar = $_FILES['avatar'];
        $avatar_name = $avatar['name'];
        $avatar_tmp_name = $avatar['tmp_name'];
        $avatar_size = $avatar['size'];

        $avatar_ext = strtolower(pathinfo($avatar_name, PATHINFO_EXTENSION));
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');

        if (in_array($avatar_ext, $allowed_extensions)) {
            $avatar_new_name = "avatar_" . $user_id . "_" . time() . "." . $avatar_ext;
            $avatar_path = 'uploads/' . $avatar_new_name;

            if ($avatar_size < 1000000) {
                if (!file_exists('uploads')) {
                    mkdir('uploads', 0755, true);
                }

                if (move_uploaded_file($avatar_tmp_name, $avatar_path)) {
                    $avatar_path = mysqli_real_escape_string($conn, $avatar_path);
                    mysqli_query($conn, "UPDATE users SET avatar='$avatar_path' WHERE id='$user_id'");
                    $_SESSION['avatar'] = $avatar_path;
                } else {
                    $error = "Failed to upload file. Please try again.";
                }
            } else {
                $error = "File is too large. The maximum allowed file size is 1MB.";
            }
        } else {
            $error = "Invalid file type. Only JPG, JPEG, PNG, and GIF formats are allowed.";
        }
    }

    if (isset($_POST['delete_avatar']) && $_POST['delete_avatar'] == '1') {
        if (!empty($user['avatar']) && file_exists($user['avatar'])) {
            if (unlink($user['avatar'])) {
                mysqli_query($conn, "UPDATE users SET avatar=NULL WHERE id='$user_id'");
                $_SESSION['avatar'] = NULL;
                $avatar_path = NULL;
                $success = "Profile picture deleted successfully!";
            } else {
                $error = "Failed to delete the profile picture. Please try again.";
            }
        } else {
            mysqli_query($conn, "UPDATE users SET avatar=NULL WHERE id='$user_id'");
            $_SESSION['avatar'] = NULL;
            $avatar_path = NULL;
            $success = "Profile picture removed successfully!";
        }
    }

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND id != '$user_id'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Email already used by another account.";
    } else {
        mysqli_query($conn, "UPDATE users SET username='$username', email='$email', address='$address', state='$state', postcode='$postcode', phone='$phone', avatar='$avatar_path' WHERE id='$user_id'");
        $_SESSION['username'] = $username;
        if (empty($success)) {
            $success = "Profile updated successfully!";
        }

        $result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
        $user = mysqli_fetch_assoc($result);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | Little&Co.</title>

    <link rel="stylesheet" href="css/edit_profile.css">
</head>
<body>

<div class="edit-shell">
    <div class="edit-layout">

        <div class="showcase">
            <span class="brand-pill">Little&Co. • Edit Your Profile</span>
            <h1>Make your profile beautifully yours</h1>
            <p class="desc">
                Update your personal details, change your profile picture, and keep your Little&Co. account looking just the way you want.
            </p>

            <div class="feature-pills">
                <span>Profile Updates</span>
                <span>Avatar Upload</span>
                <span>Easy Editing</span>
                <span>Beautiful Experience</span>
            </div>

            <div class="mini-cards">
                <div class="mini-card">
                    <h3>Update Details</h3>
                    <p>Keep your personal information accurate and ready for a smoother shopping experience.</p>
                </div>

                <div class="mini-card">
                    <h3>Personal Touch</h3>
                    <p>Upload or remove your profile picture to make your account feel more personal.</p>
                </div>
            </div>
        </div>

        <div class="edit-card">
            <div class="card-inner">

                <div class="logo-line">
                    <a href="home.php">Little<span>&Co.</span></a>
                </div>

                <h1 class="page-title">Edit Profile</h1>
                <p class="page-subtitle">Update your account details below</p>

                <?php if (!empty($error)): ?>
                    <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <p class="success-msg"><?php echo htmlspecialchars($success); ?></p>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">

                    <div class="avatar-panel">
                        <h3>Profile Picture</h3>

                        <div class="avatar-row">
                            <div class="avatar-circle">
                                <?php if (!empty($_SESSION['avatar'])): ?>
                                    <img src="<?php echo $_SESSION['avatar']; ?>?t=<?php echo time(); ?>" alt="Avatar">
                                <?php else: ?>
                                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                <?php endif; ?>
                            </div>

                            <div class="avatar-actions">
                                <input type="file" name="avatar" accept="image/*">
                                <?php if (!empty($_SESSION['avatar'])): ?>
                                    <button type="submit" name="delete_avatar" value="1" class="delete-btn">Delete Avatar</button>
                                <?php endif; ?>
                                <div class="avatar-note">
                                    Supported formats: JPG, JPEG, PNG, GIF • Maximum size: 1MB
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>

                        <div class="form-group full">
                            <label>Address</label>
                            <input type="text" name="address" value="<?php echo htmlspecialchars($user['address']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>State</label>
                            <select name="state" required>
                                <option value="<?php echo htmlspecialchars($user['state']); ?>"><?php echo htmlspecialchars($user['state']); ?></option>
                                <option value="Johor">Johor</option>
                                <option value="Kedah">Kedah</option>
                                <option value="Kelantan">Kelantan</option>
                                <option value="Melaka">Melaka</option>
                                <option value="Negeri Sembilan">Negeri Sembilan</option>
                                <option value="Pahang">Pahang</option>
                                <option value="Perak">Perak</option>
                                <option value="Perlis">Perlis</option>
                                <option value="Pulau Pinang">Pulau Pinang</option>
                                <option value="Sabah">Sabah</option>
                                <option value="Sarawak">Sarawak</option>
                                <option value="Selangor">Selangor</option>
                                <option value="Terengganu">Terengganu</option>
                                <option value="Kuala Lumpur">Kuala Lumpur</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Postcode</label>
                            <input type="text" name="postcode" value="<?php echo htmlspecialchars($user['postcode']); ?>" required>
                        </div>

                        <div class="form-group full">
                            <label>Phone Number</label>
                            <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                        </div>
                    </div>

                    <div class="action-row">
                        <button type="submit" class="save-btn">Save Changes</button>
                        <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

</body>
</html>