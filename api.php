<?php
ob_start();
require 'config.php';

date_default_timezone_set('Asia/Kolkata');

// Optional PHPMailer for Email OTP (place PHPMailer inside provider/PHPMailer/)
$phpmailerAvailable = file_exists(__DIR__ . '/PHPMailer/src/PHPMailer.php')
    && file_exists(__DIR__ . '/PHPMailer/src/SMTP.php')
    && file_exists(__DIR__ . '/PHPMailer/src/Exception.php');

if ($phpmailerAvailable) {
    require_once __DIR__ . '/PHPMailer/src/Exception.php';
    require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
    require_once __DIR__ . '/PHPMailer/src/SMTP.php';
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'export_jobs_csv') {
    if (!isset($_SESSION['provider_id'])) {
        ob_end_clean();
        exit("Login required");
    }
    $pid = (int)$_SESSION['provider_id'];
    ob_end_clean();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=provider_jobs_' . date('Y-m-d') . '.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Booking ID', 'Customer Name', 'Mobile', 'Date', 'Time Slot', 'Hours', 'Amount', 'Address', 'Urgent', 'Status']);
    $res = $conn->query("SELECT b.booking_id, u.full_name, u.mobile, b.service_date, b.time_slot, b.booked_hours, b.calculated_amount, b.service_address, b.is_urgent, b.status
                         FROM bookings b JOIN users u ON b.user_id=u.user_id
                         WHERE b.provider_id=$pid ORDER BY b.booking_id DESC");
    while ($r = $res->fetch_assoc()) {
        $r['is_urgent'] = $r['is_urgent'] ? 'Urgent' : 'Normal';
        fputcsv($out, $r);
    }
    fclose($out);
    exit;
}

function sendJson($payload) {
    if (ob_get_length()) {
        ob_clean();
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload);
    exit;
}

function validateIdProof($type, $num) {
    $num = strtoupper(trim($num));
    switch ($type) {
        case 'Aadhaar Card':
            return preg_match('/^[0-9]{12}$/', $num) ? true : "Aadhaar Card must be 12 numeric digits.";
        case 'PAN Card':
            return preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/', $num) ? true : "PAN Card must be 10 characters (e.g. ABCDE1234F).";
        case 'Voter ID':
            return preg_match('/^[A-Z]{3}[0-9]{7}$/', $num) ? true : "Voter ID must be 10 characters (e.g. ABC1234567).";
        case 'Driving License':
            return preg_match('/^[A-Z]{2}[0-9]{2}[A-Z0-9]{11,12}$/', $num) ? true : "Driving License must be 15-16 characters (e.g. GJ0120220012345).";
        case 'Passport':
            return preg_match('/^[A-Z]{1}[0-9]{7}$/', $num) ? true : "Passport must be 8 characters (e.g. A1234567).";
        default:
            return "Please select a valid ID Proof type.";
    }
}

function validateFutureSlot($serviceDate, $timeSlot) {
    $today = date('Y-m-d');
    if (empty($serviceDate) || $serviceDate < $today) {
        return "Past date is not allowed! Select today ($today) or a future date.";
    }

    if ($serviceDate === $today && preg_match('/-\s*(\d{1,2}:\d{2}\s*(?:AM|PM))/i', $timeSlot, $m)) {
        $endStr = strtoupper(trim($m[1]));
        if ($endStr === '12:00 AM') {
            return true;
        }
        $slotEnd = date('H:i', strtotime($endStr));
        $currentHm = date('H:i');
        if ($slotEnd <= $currentHm) {
            return "Past shift ($timeSlot) on today's date is not allowed! Select a current or upcoming shift.";
        }
    }
    return true;
}

function calculateHoursCharge($baseVisitCharge, $hourlyCharge, $hours, $minHours = 2, $maxHours = 24) {
    $minHours = max(1, (int)$minHours);
    $maxHours = max($minHours, (int)$maxHours);
    $hours    = max($minHours, min($maxHours, (int)$hours));
    $rate     = ((float)$hourlyCharge > 0) ? (float)$hourlyCharge : (float)$baseVisitCharge;
    return [
        'hours'  => $hours,
        'rate'   => round($rate, 2),
        'amount' => round($rate * $hours, 2),
    ];
}

function buildSmtpMailer($subject, $htmlBody) {
    global $phpmailerAvailable;
    if (!$phpmailerAvailable) {
        return null;
    }

    $mailClass = 'PHPMailer\\PHPMailer\\PHPMailer';
    $mail = new $mailClass(true);
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'kvyas3900@gmail.com';
    $mail->Password   = 'lnnuybuqjabovpnp';
    $mail->SMTPSecure = $mailClass::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true,
        ],
    ];
    $mail->setFrom('kvyas3900@gmail.com', 'HomeService');
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $htmlBody;
    return $mail;
}

function sendEmailOtp($toEmail, $otp) {
    try {
        $mail = buildSmtpMailer(
            'HomeService Verification OTP',
            "<p>Your 6-digit verification OTP is: <b>{$otp}</b></p>"
        );
        if (!$mail) return false;
        $mail->addAddress($toEmail);
        return $mail->send();
    } catch (\Throwable $e) {
        return false;
    }
}

function sendSmsOtp($mobile, $otp) {
    $apiKey = "YOUR_SMS_API_KEY"; // Replace with your Fast2SMS Authorization Key
    if ($apiKey === "YOUR_SMS_API_KEY" || $apiKey === "") {
        return false;
    }

    $payload = http_build_query([
        'authorization' => $apiKey,
        'message'       => "Your HomeService verification OTP is: " . $otp,
        'route'         => 'q',
        'numbers'       => $mobile,
    ]);

    $ch = curl_init("https://www.fast2sms.com/dev/bulkV2");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    $resp = curl_exec($ch);
    $err  = curl_error($ch);
    curl_close($ch);

    if ($err || !$resp) {
        return false;
    }
    $data = json_decode($resp, true);
    return !empty($data['return']);
}

function dispatchDualOtp($email, $mobile, $otp) {
    $emailSent = !empty($email) ? sendEmailOtp($email, $otp) : false;
    $smsSent   = !empty($mobile) ? sendSmsOtp($mobile, $otp) : false;

    if ($emailSent && $smsSent) {
        return [
            'ok'  => true,
            'msg' => "6-digit OTP sent to Email ($email) and Mobile ($mobile)!"
        ];
    }
    if ($emailSent) {
        return [
            'ok'  => true,
            'msg' => "6-digit OTP sent to Email ($email)! (Add Fast2SMS API key in sendSmsOtp for mobile SMS)"
        ];
    }
    if ($smsSent) {
        return [
            'ok'  => true,
            'msg' => "6-digit OTP sent via SMS to Mobile ($mobile)!"
        ];
    }
    return [
        'ok'  => false,
        'msg' => "OTP dispatch failed. Check PHPMailer folder in provider/PHPMailer/ or SMS API config."
    ];
}

function providersHasColumn($conn, $colName) {
    $colNameEsc = $conn->real_escape_string($colName);
    $res = $conn->query("SHOW COLUMNS FROM providers LIKE '{$colNameEsc}'");
    return ($res && $res->num_rows > 0);
}

if ($action === 'send_signup_otp') {
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $idType = trim($_POST['id_type'] ?? '');
    $idNum = strtoupper(trim($_POST['id_number'] ?? ''));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendJson(["status" => "error", "msg" => "Enter a valid Email Address first!"]);
    }

    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        sendJson(["status" => "error", "msg" => "Enter a valid 10-digit Mobile Number first!"]);
    }

    $idCheck = validateIdProof($idType, $idNum);
    if ($idCheck !== true) {
        sendJson(["status" => "error", "msg" => $idCheck]);
    }

    $chk = $conn->prepare("SELECT provider_id FROM providers WHERE email=? OR mobile=?");
    $chk->bind_param("ss", $email, $mobile);
    $chk->execute();
    if ($chk->get_result()->num_rows > 0) {
        sendJson(["status" => "error", "msg" => "Email or Mobile already registered!"]);
    }

    $otp = (string)rand(100000, 999999);
    $_SESSION['prov_signup_otp'] = $otp;
    $_SESSION['prov_signup_mobile'] = $mobile;
    $_SESSION['prov_signup_email'] = $email;
    $_SESSION['prov_signup_otp_time'] = time();
    $_SESSION['prov_signup_verified'] = false;

    $sent = dispatchDualOtp($email, $mobile, $otp);
    sendJson([
        "status"      => $sent['ok'] ? "success" : "error",
        "msg"         => $sent['msg'],
        "resend_wait" => 30
    ]);
}
elseif ($action === 'send_customer_otp') {
    $email  = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendJson(["status" => "error", "msg" => "Enter a valid Customer Email Address!"]);
    }
    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        sendJson(["status" => "error", "msg" => "Enter a valid 10-digit Customer Mobile Number!"]);
    }

    $otp = (string)rand(100000, 999999);
    $_SESSION['cust_otp']          = $otp;
    $_SESSION['cust_otp_email']    = $email;
    $_SESSION['cust_otp_mobile']   = $mobile;
    $_SESSION['cust_otp_time']     = time();
    $_SESSION['cust_otp_verified'] = false;

    $sent = dispatchDualOtp($email, $mobile, $otp);
    sendJson([
        "status"      => $sent['ok'] ? "success" : "error",
        "msg"         => $sent['msg'],
        "resend_wait" => 30
    ]);
}
elseif ($action === 'verify_customer_otp') {
    $mobile     = trim($_POST['mobile'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $enteredOtp = trim($_POST['otp'] ?? $_POST['cust_otp'] ?? '');

    $otpAge      = isset($_SESSION['cust_otp_time']) ? (time() - (int)$_SESSION['cust_otp_time']) : 999999;
    $mobileMatch = empty($mobile) || (isset($_SESSION['cust_otp_mobile']) && $_SESSION['cust_otp_mobile'] === $mobile);
    $emailMatch  = empty($email)  || (isset($_SESSION['cust_otp_email'])  && strcasecmp($_SESSION['cust_otp_email'], $email) === 0);

    if ($otpAge > 600) {
        $_SESSION['cust_otp_verified'] = false;
        sendJson(["status" => "error", "msg" => "OTP expired! Click Resend New OTP."]);
    }

    if (
        isset($_SESSION['cust_otp']) &&
        $_SESSION['cust_otp'] === $enteredOtp &&
        $mobileMatch &&
        $emailMatch
    ) {
        $_SESSION['cust_otp_verified'] = true;
        sendJson(["status" => "success", "msg" => "Customer OTP Verified!"]);
    } else {
        $_SESSION['cust_otp_verified'] = false;
        sendJson(["status" => "error", "msg" => "Invalid Customer OTP! Enter the exact 6-digit OTP."]);
    }
}
elseif ($action === 'verify_signup_otp') {
    $mobile = trim($_POST['mobile'] ?? '');
    $enteredOtp = trim($_POST['signup_otp'] ?? '');

    $otpAge = isset($_SESSION['prov_signup_otp_time']) ? (time() - (int)$_SESSION['prov_signup_otp_time']) : 999999;
    if ($otpAge > 600) {
        $_SESSION['prov_signup_verified'] = false;
        sendJson(["status" => "error", "msg" => "OTP expired! Click Resend New OTP."]);
    }

    if (
        isset($_SESSION['prov_signup_otp'], $_SESSION['prov_signup_mobile']) &&
        $_SESSION['prov_signup_mobile'] === $mobile &&
        $_SESSION['prov_signup_otp'] === $enteredOtp
    ) {
        $_SESSION['prov_signup_verified'] = true;
        sendJson(["status" => "success", "msg" => "OTP Verified! Now complete Step 2."]);
    } else {
        $_SESSION['prov_signup_verified'] = false;
        sendJson(["status" => "error", "msg" => "Invalid OTP! Enter the exact 6-digit OTP."]);
    }
}
elseif ($action === 'prov_register') {
    try {
        $name = trim($_POST['full_name'] ?? '');
        $gender = trim($_POST['gender'] ?? '');
        $dob = $_POST['dob'] ?? '';
        $email = trim($_POST['email'] ?? '');
        $mobile = trim($_POST['mobile'] ?? '');
        $enteredOtp = trim($_POST['signup_otp'] ?? '');
        $idType = trim($_POST['id_type'] ?? '');
        $idNum = strtoupper(trim($_POST['id_number'] ?? ''));
        $qual = trim($_POST['qualification'] ?? '');
        $cat_id = (int)($_POST['cat_id'] ?? 0);
        $exp = trim($_POST['experience'] ?? '');
        $charge = (float)($_POST['visit_charge'] ?? 0);
        $hourlyCharge = isset($_POST['hourly_charge']) ? (float)$_POST['hourly_charge'] : $charge;
        $minHours = isset($_POST['min_hours']) ? max(1, (int)$_POST['min_hours']) : 2;
        $maxHours = isset($_POST['max_hours']) ? max($minHours, (int)$_POST['max_hours']) : 24;
        $state = trim($_POST['state'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $rawPass = $_POST['password'] ?? '';

        if (strlen($rawPass) < 1) {
            sendJson(["status" => "error", "msg" => "Please create a password!"]);
        }
        $pass = password_hash($rawPass, PASSWORD_DEFAULT);

        if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
            sendJson(["status" => "error", "msg" => "Please select a valid Gender!"]);
        }

        // 1. Check Verified OTP Session
        if (
            empty($_SESSION['prov_signup_verified']) ||
            !isset($_SESSION['prov_signup_otp'], $_SESSION['prov_signup_mobile']) ||
            $_SESSION['prov_signup_mobile'] !== $mobile ||
            $_SESSION['prov_signup_otp'] !== $enteredOtp
        ) {
            sendJson(["status" => "error", "msg" => "Invalid or Unverified OTP! Send and verify exact 6-digit OTP first."]);
        }

        // 2. Validate Fixed ID Number Format
        $idCheck = validateIdProof($idType, $idNum);
        if ($idCheck !== true) {
            sendJson(["status" => "error", "msg" => $idCheck]);
        }

        $idRef = $idType . " - " . $idNum;
        $aadhaarNo = ($idType === 'Aadhaar Card') ? $idNum : null;

        // 3. Check Duplicate Account
        $chk = $conn->prepare("SELECT provider_id FROM providers WHERE email=? OR mobile=?");
        $chk->bind_param("ss", $email, $mobile);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            sendJson(["status" => "error", "msg" => "Duplicate Account! Email or Mobile already registered."]);
        }

        if (!is_dir('uploads')) mkdir('uploads', 0777, true);
        $kycName = !empty($_FILES['kyc_doc']['name']) ? basename($_FILES['kyc_doc']['name']) : 'doc';
        $picName = !empty($_FILES['profile_photo']['name']) ? basename($_FILES['profile_photo']['name']) : 'photo.jpg';
        $kyc = "uploads/kyc_" . time() . "_" . $kycName;
        $pic = "uploads/pic_" . time() . "_" . $picName;

        if (!empty($_FILES['kyc_doc']['tmp_name'])) {
            move_uploaded_file($_FILES['kyc_doc']['tmp_name'], $kyc);
        }
        if (!empty($_FILES['profile_photo']['tmp_name'])) {
            move_uploaded_file($_FILES['profile_photo']['tmp_name'], $pic);
        }

        if (providersHasColumn($conn, 'aadhaar_no')) {
            $stmt = $conn->prepare("INSERT INTO providers (full_name, gender, dob, email, mobile, govt_id_ref, aadhaar_no, qualification, kyc_doc, profile_photo, cat_id, experience, visit_charge, hourly_charge, min_hours, max_hours, state, city, password) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param("ssssssssssisddiisss", $name, $gender, $dob, $email, $mobile, $idRef, $aadhaarNo, $qual, $kyc, $pic, $cat_id, $exp, $charge, $hourlyCharge, $minHours, $maxHours, $state, $city, $pass);
        } else {
            $stmt = $conn->prepare("INSERT INTO providers (full_name, gender, dob, email, mobile, govt_id_ref, qualification, kyc_doc, profile_photo, cat_id, experience, visit_charge, hourly_charge, min_hours, max_hours, state, city, password) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param("sssssssssisddiisss", $name, $gender, $dob, $email, $mobile, $idRef, $qual, $kyc, $pic, $cat_id, $exp, $charge, $hourlyCharge, $minHours, $maxHours, $state, $city, $pass);
        }

        if ($stmt->execute()) {
            unset($_SESSION['prov_signup_otp'], $_SESSION['prov_signup_mobile'], $_SESSION['prov_signup_email'], $_SESSION['prov_signup_otp_time'], $_SESSION['prov_signup_verified']);
            sendJson(["status" => "success", "msg" => "OTP Verified & Application Submitted! Once Admin approves KYC, you can receive bookings."]);
        } else {
            sendJson(["status" => "error", "msg" => "Registration failed: " . $stmt->error]);
        }
    } catch (\Throwable $e) {
        sendJson(["status" => "error", "msg" => "Registration error: " . $e->getMessage()]);
    }
}
elseif ($action === 'prov_login') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $stmt = $conn->prepare("SELECT * FROM providers WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();

    if ($p && password_verify($pass, $p['password'])) {
        $_SESSION['provider_id'] = $p['provider_id'];
        sendJson(["status" => "success", "msg" => "Welcome " . $p['full_name'] . "!"]);
    } else {
        sendJson(["status" => "error", "msg" => "Invalid Email or Password."]);
    }
}
elseif ($action === 'toggle_online') {
    if (!isset($_SESSION['provider_id'])) { sendJson(["status" => "error", "msg" => "Unauthorized"]); }
    $pid = (int)$_SESSION['provider_id'];
    $conn->query("UPDATE providers SET is_online = IF(is_online=1, 0, 1) WHERE provider_id=$pid");
    sendJson(["status" => "success", "msg" => "Availability status updated!"]);
}
elseif ($action === 'update_provider_hours') {
    if (!isset($_SESSION['provider_id'])) { sendJson(["status" => "error", "msg" => "Unauthorized"]); }
    $pid          = (int)$_SESSION['provider_id'];
    $hourlyCharge = max(0, (float)($_POST['hourly_charge'] ?? 0));
    $minHours     = max(1, (int)($_POST['min_hours'] ?? 2));
    $maxHours     = max($minHours, (int)($_POST['max_hours'] ?? 24));
    $hours        = isset($_POST['hours']) ? (int)$_POST['hours'] : $minHours;

    $stmt = $conn->prepare("UPDATE providers SET hourly_charge=?, min_hours=?, max_hours=? WHERE provider_id=?");
    $stmt->bind_param("diii", $hourlyCharge, $minHours, $maxHours, $pid);
    if ($stmt->execute()) {
        $calc = calculateHoursCharge($hourlyCharge, $hourlyCharge, $hours, $minHours, $maxHours);
        sendJson([
            "status" => "success",
            "msg"    => "Hours & hourly rate updated!",
            "hours"  => $calc['hours'],
            "rate"   => $calc['rate'],
            "amount" => $calc['amount'],
        ]);
    } else {
        sendJson(["status" => "error", "msg" => "Failed to update hours & charge."]);
    }
}
elseif ($action === 'update_provider_profile') {
    if (!isset($_SESSION['provider_id'])) { sendJson(["status" => "error", "msg" => "Unauthorized"]); }
    $pid = (int)$_SESSION['provider_id'];
    $name = trim($_POST['full_name'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $qual = trim($_POST['qualification'] ?? '');
    $exp = trim($_POST['experience'] ?? '');
    $charge = (float)($_POST['visit_charge'] ?? 0);
    $hourlyCharge = isset($_POST['hourly_charge']) ? (float)$_POST['hourly_charge'] : $charge;
    $minHours = isset($_POST['min_hours']) ? max(1, (int)$_POST['min_hours']) : 2;
    $maxHours = isset($_POST['max_hours']) ? max($minHours, (int)$_POST['max_hours']) : 24;
    $state = trim($_POST['state'] ?? '');
    $city = trim($_POST['city'] ?? '');

    if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
        sendJson(["status" => "error", "msg" => "Please select a valid Gender!"]);
    }

    if (!empty($_FILES['profile_photo']['name'])) {
        if (!is_dir('uploads')) mkdir('uploads', 0777, true);
        $pic = "uploads/pic_" . time() . "_" . basename($_FILES['profile_photo']['name']);
        move_uploaded_file($_FILES['profile_photo']['tmp_name'], $pic);
        $stmt = $conn->prepare("UPDATE providers SET full_name=?, gender=?, mobile=?, qualification=?, experience=?, visit_charge=?, hourly_charge=?, min_hours=?, max_hours=?, state=?, city=?, profile_photo=? WHERE provider_id=?");
        $stmt->bind_param("sssssddiisssi", $name, $gender, $mobile, $qual, $exp, $charge, $hourlyCharge, $minHours, $maxHours, $state, $city, $pic, $pid);
    } else {
        $stmt = $conn->prepare("UPDATE providers SET full_name=?, gender=?, mobile=?, qualification=?, experience=?, visit_charge=?, hourly_charge=?, min_hours=?, max_hours=?, state=?, city=? WHERE provider_id=?");
        $stmt->bind_param("sssssddiissi", $name, $gender, $mobile, $qual, $exp, $charge, $hourlyCharge, $minHours, $maxHours, $state, $city, $pid);
    }
    if ($stmt->execute()) {
        sendJson(["status" => "success", "msg" => "Worker Profile Updated!"]);
    } else {
        sendJson(["status" => "error", "msg" => "Update failed."]);
    }
}
elseif ($action === 'update_payment_status') {
    $bid    = (int)($_POST['booking_id'] ?? 0);
    $method = trim($_POST['payment_method'] ?? 'Cash');
    $status = strtolower(trim($_POST['payment_status'] ?? 'paid'));

    $allowedMethods = ['Cash', 'UPI', 'Card', 'Net Banking'];
    if (!in_array($method, $allowedMethods, true)) {
        $method = 'Cash';
    }
    if (!in_array($status, ['unpaid', 'paid'], true)) {
        sendJson(["status" => "error", "msg" => "Invalid payment status"]);
    }

    $paidAt = ($status === 'paid') ? date('Y-m-d H:i:s') : null;
    $stmt = $conn->prepare("UPDATE bookings SET payment_method=?, payment_status=?, paid_at=? WHERE booking_id=?");
    $stmt->bind_param("sssi", $method, $status, $paidAt, $bid);

    if ($stmt->execute()) {
        sendJson([
            "status"         => "success",
            "msg"            => "Payment marked as " . strtoupper($status) . " via $method!",
            "payment_method" => $method,
            "payment_status" => $status,
        ]);
    } else {
        sendJson(["status" => "error", "msg" => "Failed to update payment status."]);
    }
}
elseif ($action === 'send_bill_email') {
    $bid = (int)($_POST['booking_id'] ?? 0);
    $q = $conn->query("SELECT b.*, u.full_name AS uname, u.email AS uemail, u.mobile AS umobile,
                              p.full_name AS pname, p.email AS pemail, p.mobile AS pmobile, p.visit_charge, c.cat_name
                       FROM bookings b
                       JOIN users u ON b.user_id = u.user_id
                       JOIN providers p ON b.provider_id = p.provider_id
                       JOIN categories c ON p.cat_id = c.cat_id
                       WHERE b.booking_id = $bid");
    $row = $q ? $q->fetch_assoc() : null;
    if (!$row) {
        sendJson(["status" => "error", "msg" => "Booking not found."]);
    }

    $hrs    = max(1, (int)($row['booked_hours'] ?? 2));
    $amount = ((float)($row['calculated_amount'] ?? 0) > 0)
        ? (float)$row['calculated_amount']
        : ((float)$row['visit_charge'] * $hrs);
    $payMethod = htmlspecialchars($row['payment_method'] ?? 'Cash');
    $payStatus = strtoupper($row['payment_status'] ?? 'unpaid');

    $html = "<h3>HomeService Bill / Receipt — Booking #{$row['booking_id']}</h3>
             <p><b>Customer:</b> " . htmlspecialchars($row['uname']) . " ({$row['umobile']})<br>
             <b>Provider:</b> " . htmlspecialchars($row['pname']) . " — " . htmlspecialchars($row['cat_name']) . " ({$row['pmobile']})<br>
             <b>Date & Shift:</b> {$row['service_date']} | {$row['time_slot']}<br>
             <b>Hours:</b> {$hrs} hr(s)<br>
             <b>Total Amount:</b> ₹" . number_format($amount, 2) . "<br>
             <b>Payment Type:</b> {$payMethod}<br>
             <b>Payment Status:</b> <b>{$payStatus}</b></p>";

    try {
        $mail = buildSmtpMailer("HomeService Bill Receipt — Booking #{$row['booking_id']}", $html);
        if (!$mail) {
            sendJson(["status" => "error", "msg" => "PHPMailer folder not found in provider/PHPMailer/."]);
        }
        $recipients = [];
        if (!empty($row['uemail'])) {
            $mail->addAddress($row['uemail'], $row['uname']);
            $recipients[] = "Customer ({$row['uemail']})";
        }
        if (!empty($row['pemail'])) {
            $mail->addCC($row['pemail'], $row['pname']);
            $recipients[] = "Provider ({$row['pemail']})";
        }
        if (empty($recipients)) {
            sendJson(["status" => "error", "msg" => "Customer or Provider email address missing."]);
        }
        if ($mail->send()) {
            sendJson(["status" => "success", "msg" => "Bill sent via Email to " . implode(" & ", $recipients) . "!"]);
        } else {
            sendJson(["status" => "error", "msg" => "Failed to send bill email."]);
        }
    } catch (\Throwable $e) {
        sendJson(["status" => "error", "msg" => "Mail error: " . $e->getMessage()]);
    }
}
elseif ($action === 'update_job_status') {
    if (!isset($_SESSION['provider_id'])) { sendJson(["status" => "error", "msg" => "Unauthorized"]); }
    $pid = (int)$_SESSION['provider_id'];
    $bid = (int)($_POST['booking_id'] ?? 0);
    $st = $_POST['status'] ?? '';
    if (!in_array($st, ['accepted', 'cancelled'])) { sendJson(["status" => "error", "msg" => "Invalid status"]); }

    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE booking_id=? AND provider_id=? AND status='pending'");
    $stmt->bind_param("sii", $st, $bid, $pid);
    $stmt->execute();
    sendJson(["status" => "success", "msg" => "Job marked as " . strtoupper($st)]);
}
elseif ($action === 'complete_job_otp') {
    if (!isset($_SESSION['provider_id'])) { sendJson(["status" => "error", "msg" => "Unauthorized"]); }
    $pid = (int)$_SESSION['provider_id'];
    $bid = (int)($_POST['booking_id'] ?? 0);
    $otp = trim($_POST['job_otp'] ?? '');

    $chk = $conn->prepare("SELECT booking_id FROM bookings WHERE booking_id=? AND provider_id=? AND job_otp=? AND status='accepted'");
    $chk->bind_param("iis", $bid, $pid, $otp);
    $chk->execute();
    if ($chk->get_result()->num_rows > 0) {
        $conn->query("UPDATE bookings SET status='completed' WHERE booking_id=$bid AND provider_id=$pid");
        sendJson(["status" => "success", "msg" => "OTP Verified! Job Completed."]);
    } else {
        sendJson(["status" => "error", "msg" => "Invalid OTP! Ask customer for exact 4-digit OTP."]);
    }
}
else {
    sendJson(["status" => "error", "msg" => "Invalid action."]);
}