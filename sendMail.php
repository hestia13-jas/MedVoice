<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';


function sendRecoveryCode($toEmail, $code) {
    $mail = new PHPMailer(true);

    try {
        // SMTP Settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'medvoice.ph@gmail.com';     // <--- CHANGE THIS
        $mail->Password   = 'wacu xzch yhft dgrk';        // <--- CHANGE THIS
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Email Header
        $mail->setFrom('YOUR_GMAIL@gmail.com', 'MediVoice Support');
        $mail->addAddress($toEmail);

        // Create a beautiful and warm HTML email
        $mail->isHTML(true);
        $mail->Subject = "Your MediVoice Password Recovery Code";

        $mail->Body = "
        <div style='
            width:100%;
            background:#f4f7ff;
            padding:40px 0;
            font-family:Poppins, sans-serif;
            text-align:center;
        '>
            <div style='
                max-width:600px;
                margin:auto;
                background:white;
                padding:40px;
                border-radius:15px;
                box-shadow:0px 5px 20px rgba(0,0,0,0.12);
            '>
                <h2 style='color:#0051c9; font-size:28px; margin-bottom:10px;'>
                    Hello from MediVoice! 
                </h2>

                <p style='font-size:16px; color:#333; margin-bottom:25px;'>
                    We're here to assist you in resetting your password safely.  
                    Below is your **verification code** — simply enter it on the website to continue.
                </p>

                <div style='
                    background:#eaf0ff;
                    padding:25px;
                    border-radius:12px;
                    margin-bottom:30px;
                '>
                    <h1 style='
                        font-size:42px;
                        color:#0051c9;
                        letter-spacing:5px;
                        margin:0;
                    '>
                        $code
                    </h1>
                </div>

                <p style='font-size:15px; color:#444; margin-bottom:25px;'>
                    This code will expire in <b>10 minutes</b> for your security.<br>
                    If you didn’t request this, you can safely ignore this email.
                </p>

                <p style='font-size:15px; color:#555; margin-top:20px;'>
                    Thank you for trusting <b>MediVoice</b>!<br>
                    We're always here to help you stay safe and secure. 
                </p>

                <p style='
                    font-size:13px;
                    color:#999;
                    margin-top:30px;
                '>
                    Need support? You can reply to this email anytime.
                </p>
            </div>
        </div>
        ";

        return $mail->send();
    } catch (Exception $e) {
        return false;
    }
}
?>
