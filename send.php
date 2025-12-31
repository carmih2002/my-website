<?php
// האימייל שלך – מנהל האתר
$adminEmail = "youremail@example.com";

// קבלת הנתונים מהטופס
$userEmail = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

// בדיקה בסיסית
if (empty($userEmail) || empty($message)) {
    echo "חובה למלא את כל השדות";
    exit;
}

// נושא המייל
$subject = "פנייה חדשה מאתר האינטרנט";

// תוכן המייל
$body = "אימייל השולח: $userEmail\n\nהודעה:\n$message";

// כותרות
$headers = "From: $userEmail";

// שליחת המייל
if (mail($adminEmail, $subject, $body, $headers)) {
    echo "ההודעה נשלחה בהצלחה!";
} else {
    echo "שגיאה בשליחת ההודעה";
}
?>
