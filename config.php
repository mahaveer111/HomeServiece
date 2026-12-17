<?php
header('Content-Type: application/json');
require 'config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// 1. CUSTOMER REGISTER (Duplicate Email / Mobile Check)
if ($action === 'cust_register') {
    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $addr = trim($_POST['address']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $chk = $conn->prepare("SELECT user_id FROM users WHERE email=? OR mobile=?");
    $chk->bind_param("ss", $email, $mobile);
    $chk->execute();
    if ($chk->get_result()->num_rows > 0) {
        echo json_encode(["status" => "error", "msg" => "Duplicate Account! Aa Email ke Mobile thi account pehle thi chhe."]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO users (full_name, email, mobile, password, address) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $name, $email, $mobile, $pass, $addr);
    echo $stmt->execute()
        ? json_encode(["status" => "success", "msg" => "Registration Successful! Have tame login kari shako chho."])
        : json_encode(["status" => "error", "msg" => "Registration failed."]);
}

// 2. CUSTOMER LOGIN
elseif ($action === 'cust_login') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_address'] = $user['address'];
        echo json_encode(["status" => "success", "msg" => "Welcome " . $user['full_name'] . "!"]);
    } else {
        echo json_encode(["status" => "error", "msg" => "Invalid Email or Password."]);
    }
}

// 3. WORKER / PROVIDER APPLY (Original Aadhaar/Mobile/Email Check + Qualification + KYC Upload)
elseif ($action === 'prov_register') {
    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $aadhaar = trim($_POST['aadhaar_no']);
    $qual = trim($_POST['qualification']);
    $cat_id = (int)$_POST['cat_id'];
    $exp = trim($_POST['experience']);
    $charge = (float)$_POST['visit_charge'];
    $city = trim($_POST['city']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $chk = $conn->prepare("SELECT provider_id FROM providers WHERE email=? OR mobile=? OR aadhaar_no=?");
    $chk->bind_param("sss", $email, $mobile, $aadhaar);
    $chk->execute();
    if ($chk->get_result()->num_rows > 0) {
        echo json_encode(["status" => "error", "msg" => "Duplicate Profile! Email, Mobile, ke Aadhaar pehle thi registered chhe."]);
        exit;
    }

    if (!is_dir('uploads')) mkdir('uploads', 0777, true);
    $kyc = "uploads/kyc_" . time() . "_" . basename($_FILES['kyc_doc']['name']);
    $pic = "uploads/pic_" . time() . "_" . basename($_FILES['profile_photo']['name']);
    move_uploaded_file($_FILES['kyc_doc']['tmp_name'], $kyc);
    move_uploaded_file($_FILES['profile_photo']['tmp_name'], $pic);

    $stmt = $conn->prepare("INSERT INTO providers (full_name, email, mobile, aadhaar_no, qualification, kyc_doc, profile_photo, cat_id, experience, visit_charge, city, password) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssssisdss", $name, $email, $mobile, $aadhaar, $qual, $kyc, $pic, $cat_id, $exp, $charge, $city, $pass);
    echo $stmt->execute()
        ? json_encode(["status" => "success", "msg" => "Application Submit thai gai! Admin KYC verify kare pachi tamari profile live thase."])
        : json_encode(["status" => "error", "msg" => "Profile save karva ma error aavi."]);
}

// 4. WORKER / PROVIDER LOGIN
elseif ($action === 'prov_login') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM providers WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();

    if ($p && password_verify($pass, $p['password'])) {
        $_SESSION['provider_id'] = $p['provider_id'];
        $_SESSION['provider_name'] = $p['full_name'];
        echo json_encode(["status" => "success", "msg" => "Worker Login Successful!"]);
    } else {
        echo json_encode(["status" => "error", "msg" => "Galat Email ke Password!"]);
    }
}

// 5. ADMIN LOGIN
elseif ($action === 'admin_login') {
    $u = trim($_POST['username']);
    $p = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=? AND password=?");
    $stmt->bind_param("ss", $u, $p);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION['admin'] = $u;
        echo json_encode(["status" => "success", "msg" => "Admin Login Successful!"]);
    } else {
        echo json_encode(["status" => "error", "msg" => "Wrong Admin Username or Password!"]);
    }
}

// 6. ADMIN KYC VERIFY (Approve / Reject Worker)
elseif ($action === 'verify_kyc') {
    $pid = (int)$_POST['provider_id'];
    $st = $_POST['status'];
    $stmt = $conn->prepare("UPDATE providers SET kyc_status=? WHERE provider_id=?");
    $stmt->bind_param("si", $st, $pid);
    $stmt->execute();
    echo json_encode(["status" => "success", "msg" => "Worker status updated to " . strtoupper($st)]);
}

// 7. ADMIN ADD NEW CATEGORY
elseif ($action === 'add_category') {
    $grp = trim($_POST['cat_group']);
    $cat = trim($_POST['cat_name']);
    $stmt = $conn->prepare("INSERT INTO categories (cat_group, cat_name) VALUES (?,?)");
    $stmt->bind_param("ss", $grp, $cat);
    echo $stmt->execute()
        ? json_encode(["status" => "success", "msg" => "Navi Work Category add thai gai!"])
        : json_encode(["status" => "error", "msg" => "Aa category pehle thi chhe."]);
}

// 8. FETCH VERIFIED WORKERS + QUALIFICATION + GENUINE REVIEWS (JSON)
elseif ($action === 'get_providers') {
    $cat = $_GET['cat_id'] ?? '';
    $city = trim($_GET['city'] ?? '');

    $sql = "SELECT p.provider_id, p.full_name, p.qualification, p.profile_photo, p.experience, p.visit_charge, p.city, c.cat_name, c.cat_group,
            COALESCE(ROUND(AVG(r.rating),1), 0) AS avg_rating, COUNT(r.review_id) AS total_reviews
            FROM providers p
            JOIN categories c ON p.cat_id = c.cat_id
            LEFT JOIN reviews r ON p.provider_id = r.provider_id
            WHERE p.kyc_status = 'verified'";

    if ($cat !== '') $sql .= " AND p.cat_id = " . (int)$cat;
    if ($city !== '') $sql .= " AND p.city LIKE '%" . $conn->real_escape_string($city) . "%'";
    $sql .= " GROUP BY p.provider_id ORDER BY avg_rating DESC";

    $res = $conn->query($sql);
    $out = [];
    while ($row = $res->fetch_assoc()) {
        $pid = (int)$row['provider_id'];
        $rq = $conn->query("SELECT r.rating, r.comment, DATE_FORMAT(r.created_at, '%d %b %Y') AS rdate, u.full_name 
                            FROM reviews r JOIN users u ON r.user_id = u.user_id 
                            WHERE r.provider_id = $pid ORDER BY r.review_id DESC");
        $row['reviews'] = $rq->fetch_all(MYSQLI_ASSOC);
        $out[] = $row;
    }
    echo json_encode($out);
}

// 9. BOOK SERVICE (Generates 4-Digit Job OTP)
elseif ($action === 'book_service') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(["status" => "error", "msg" => "Booking karva mate pehle Customer Login karo!"]);
        exit;
    }
    $uid = (int)$_SESSION['user_id'];
    $pid = (int)$_POST['provider_id'];
    $date = $_POST['service_date'];
    $slot = $_POST['time_slot'];
    $addr = trim($_POST['service_address']);
    $note = trim($_POST['problem_note']);
    $otp = rand(1000, 9999);

    $stmt = $conn->prepare("INSERT INTO bookings (user_id, provider_id, service_date, time_slot, service_address, problem_note, job_otp) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("iisssss", $uid, $pid, $date, $slot, $addr, $note, $otp);

    echo $stmt->execute()
        ? json_encode(["status" => "success", "msg" => "Booking Confirmed! Tamaro Job OTP: $otp (Kaam puru thaya pachi worker ne aapvo)."])
        : json_encode(["status" => "error", "msg" => "Booking failed."]);
}

// 10. CUSTOMER CANCEL BOOKING (Only if Pending)
elseif ($action === 'cancel_booking') {
    $bid = (int)$_POST['booking_id'];
    $uid = (int)$_SESSION['user_id'];
    $conn->query("UPDATE bookings SET status='cancelled' WHERE booking_id=$bid AND user_id=$uid AND status='pending'");
    echo json_encode(["status" => "success", "msg" => "Booking Cancelled."]);
}

// 11. WORKER ACCEPT / REJECT JOB
elseif ($action === 'update_booking') {
    $bid = (int)$_POST['booking_id'];
    $st = $_POST['status'];
    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE booking_id=?");
    $stmt->bind_param("si", $st, $bid);
    $stmt->execute();
    echo json_encode(["status" => "success", "msg" => "Job marked as " . strtoupper($st)]);
}

// 12. WORKER COMPLETE JOB WITH CUSTOMER OTP
elseif ($action === 'complete_job') {
    $bid = (int)$_POST['booking_id'];
    $otp = trim($_POST['job_otp']);
    $chk = $conn->prepare("SELECT booking_id FROM bookings WHERE booking_id=? AND job_otp=?");
    $chk->bind_param("is", $bid, $otp);
    $chk->execute();
    if ($chk->get_result()->num_rows > 0) {
        $conn->query("UPDATE bookings SET status='completed' WHERE booking_id=$bid");
        echo json_encode(["status" => "success", "msg" => "OTP Verified! Kaam Complete thai gayu."]);
    } else {
        echo json_encode(["status" => "error", "msg" => "Galat OTP! Customer pase thi sacho OTP lo."]);
    }
}

// 13. SUBMIT GENUINE VERIFIED REVIEW (Only After Job Completed)
elseif ($action === 'submit_review') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(["status" => "error", "msg" => "Unauthorized!"]);
        exit;
    }
    $bid = (int)$_POST['booking_id'];
    $uid = (int)$_SESSION['user_id'];
    $pid = (int)$_POST['provider_id'];
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    $chk = $conn->prepare("SELECT booking_id FROM bookings WHERE booking_id=? AND user_id=? AND status='completed'");
    $chk->bind_param("ii", $bid, $uid);
    $chk->execute();
    if ($chk->get_result()->num_rows === 0) {
        echo json_encode(["status" => "error", "msg" => "Kaam complete thaya pachi j tame review aapi shako chho!"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO reviews (booking_id, user_id, provider_id, rating, comment) VALUES (?,?,?,?,?)");
    $stmt->bind_param("iiiis", $bid, $uid, $pid, $rating, $comment);
    echo $stmt->execute()
        ? json_encode(["status" => "success", "msg" => "Tamaro Original Review live thai gayo chhe!"])
        : json_encode(["status" => "error", "msg" => "Tame aa booking par review pehle thi aapi didho chhe."]);
}
?>