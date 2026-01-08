<?php
// ================= SECURITY =================
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit();
}

// ================= SANITIZE =================
$name   = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES);
$phone  = htmlspecialchars(trim($_POST['phone'] ?? ''), ENT_QUOTES);
$pickup = htmlspecialchars(trim($_POST['pickup'] ?? ''), ENT_QUOTES);
$drop   = htmlspecialchars(trim($_POST['drop'] ?? ''), ENT_QUOTES);
$source = htmlspecialchars(trim($_POST['source'] ?? 'Website Form'), ENT_QUOTES);

// ================= VALIDATION =================
if ($name === '' || $phone === '' || $pickup === '' || $drop === '') {
    echo "Required fields missing.";
    exit();
}

// ================= EMAIL SETTINGS =================
$to = "Kairavpachauri1986@gmail.com";
$subject = "🚖 New Cab Booking – Kanav Travels";

$fromEmail = "no-reply@kanavtravels.com";
$fromName  = "Kanav Travels";

// ================= EMAIL BODY =================
$message = "
<html>
<head>
  <style>
    body { font-family: Arial; background:#f4f4f4; }
    table { border-collapse: collapse; width: 100%; background:#fff; }
    td { padding: 12px; border: 1px solid #ddd; }
    h2 { color:#0f172a; }
  </style>
</head>
<body>

<h2>📩 New Cab Booking Request</h2>

<table>
<tr><td><strong>Name</strong></td><td>{$name}</td></tr>
<tr><td><strong>Phone</strong></td><td>{$phone}</td></tr>
<tr><td><strong>Pickup</strong></td><td>{$pickup}</td></tr>
<tr><td><strong>Drop</strong></td><td>{$drop}</td></tr>
<tr><td><strong>Form Source</strong></td><td>{$source}</td></tr>
</table>

<br>
<p>
<strong>Brand:</strong> Kanav Travels<br>
<strong>Website:</strong> www.kanavtravels.com<br>
<strong>Contact:</strong> 9555222101<br>
<strong>Address:</strong> Harsh Vihar, Delhi – 110093
</p>

</body>
</html>
";

// ================= HEADERS =================
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "From: {$fromName} <{$fromEmail}>\r\n";
$headers .= "Reply-To: {$to}\r\n";

// ================= SEND =================
if (mail($to, $subject, $message, $headers)) {
    header("Location: thankyou.html");
    exit();
} else {
    echo "Mail sending failed. Please contact admin.";
}
?>
