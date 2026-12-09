@if(isset($options['language']) && $options['language']=="de")
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>High Energy Mind - Sign UP</title>
 
</head>

<body style="font-family: Poppins, sans-serif;border: 0;margin: 0;padding: 0;">
    <div class="order-block" style=" width: 600px; margin: 0 auto 0px; /* font-weight: 400; */ ">
        <div class="full-block order-delivery" style="width: 100%; border-radius: 15px; box-shadow: 0px 10px 50px 0px #1967891a; background: #fdfeff; margin: 5px 0;  overflow: hidden;">
            <div class="log_img" style="background-color: #f8f8f8; padding: 30px;"><h2 style="text-align:center; margin:0; color:#111111;">{{ $options['title'] }}</h2></div>

            <div class="pass-block" style="padding: 20px 20px 10px 20px;">

                <p style="margin: 5px 0 5px 0; color:#111111;">Hallo {{ $options['first_name'] }},</p> 
                <p style="margin: 5px 0 5px 0; color:#111111;">du hast eine Anfrage zum Zurücksetzen deines Passworts für deinen Account in der HighEnergyMind App gestellt. Um ein neues Passwort festzulegen, gib bitte den folgenden Code ein.</p>
                <p style="margin: 5px 0 5px 0; color:#111111; font-size:24px;"><strong>{{ $options['otp'] }}</strong></p>
                <p style="margin: 5px 0 5px 0; color:#111111;">Bei Fragen kannst du jederzeit an support@highenergymind.app schreiben.</p>
                <p style="margin: 5px 0 5px 0; color:#111111;">Alles Liebe,</p>
                <p style="margin: 5px 0 5px 0; color:#111111;">Philipp und das HighEnergyMind Team</p>
                <!--
                    <div class="app_info" style="padding: 20px 0 0;">
                        <p style=" text-align: left; padding: 0; font-size: 15px; line-height: 31px;color: #000; margin-top: 0px; margin-bottom: 0;"><span style="font-weight: 500;">App Version: </span>0.2.45.3.231</p>
                        <p style=" text-align: left; padding: 0; font-size: 15px; line-height: 31px;color: #000; margin-top: 0px; margin-bottom: 0;"><span style="font-weight: 500;">Device:  </span>iPhone 14</p>
                        <p style=" text-align: left; padding: 0; font-size: 15px; line-height: 31px;color: #000; margin-top: 0px; margin-bottom: 0;"><span style="font-weight: 500;">User Status:  </span> <span>Free User</span> <span style="display: none;">Active Trial</span> <span style="display: none;">Subscribed</span> </p>
                        <p style=" text-align: left; padding: 0; font-size: 15px; line-height: 31px;color: #000; margin-top: 0px; margin-bottom: 0;"><span style="font-weight: 500;">User account email: </span>account@mail.com</p>
                    </div> 
                -->
            </div>
            <div><p style="font-size: 10px; text-align: center; color:#111111;">High Energy Mind, Stefan-George-Ring 2, 81929 München, Deutschland</p></div>
            <!-- <ul style="display: flex; list-style: none; gap: 30px; justify-content: center; padding: 0; font-size: 10px; width:50%; margin:auto;">
                <li><a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/">Website</a></li>
                <li><a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/impressum/">Impressum</a></li>
                <li><a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/datenschutz/">Datenschutzerklärung</a></li>
            </ul>  -->
            <p style="font-size:10px; width:100%; text-align: center;">
                <a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/">Website</a> |  <a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/impressum/">Impressum</a> | <a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/datenschutz/">Datenschutzerklärung</a>
            </p>
        </div>
    </div>
    </div>
</body>
</html>
@else
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>High Energy Mind - Sign UP</title>
 
</head>

<body style="font-family: Poppins, sans-serif;border: 0;margin: 0;padding: 0;">
    <div class="order-block" style=" width: 600px; margin: 0 auto 0px; /* font-weight: 400; */ ">
        <div class="full-block order-delivery" style="width: 100%; border-radius: 15px; box-shadow: 0px 10px 50px 0px #1967891a; background: #fdfeff; margin: 5px 0;  overflow: hidden;">
            <div class="log_img" style="background-color: #f8f8f8; padding: 30px;"><h2 style="text-align:center; margin:0; color:#111111;">{{ $options['title'] }}</h2></div>

            <div class="pass-block" style="padding: 20px 20px 10px 20px;">

                <p style="margin: 5px 0 5px 0; color:#111111;">Hallo {{ $options['first_name'] }},</p> 
                <p style="margin: 5px 0 5px 0; color:#111111;">You have requested to reset your password for your account in the HighEnergyMind app. To set a new password, please enter the following code.</p>
                <p style="margin: 5px 0 5px 0; color:#111111; font-size:24px;"><strong>{{ $options['otp'] }}</strong></p>
                <p style="margin: 5px 0 5px 0; color:#111111;">If you have any questions, you can always write to support@highenergymind.app.</p>
                <p style="margin: 5px 0 5px 0; color:#111111;">Best regards,</p>
                <p style="margin: 5px 0 5px 0; color:#111111;">Philipp and the HighEnergyMind Team</p>
                <!--
                    <div class="app_info" style="padding: 20px 0 0;">
                        <p style=" text-align: left; padding: 0; font-size: 15px; line-height: 31px;color: #000; margin-top: 0px; margin-bottom: 0;"><span style="font-weight: 500;">App Version: </span>0.2.45.3.231</p>
                        <p style=" text-align: left; padding: 0; font-size: 15px; line-height: 31px;color: #000; margin-top: 0px; margin-bottom: 0;"><span style="font-weight: 500;">Device:  </span>iPhone 14</p>
                        <p style=" text-align: left; padding: 0; font-size: 15px; line-height: 31px;color: #000; margin-top: 0px; margin-bottom: 0;"><span style="font-weight: 500;">User Status:  </span> <span>Free User</span> <span style="display: none;">Active Trial</span> <span style="display: none;">Subscribed</span> </p>
                        <p style=" text-align: left; padding: 0; font-size: 15px; line-height: 31px;color: #000; margin-top: 0px; margin-bottom: 0;"><span style="font-weight: 500;">User account email: </span>account@mail.com</p>
                    </div> 
                -->
            </div>
            <div><p style="font-size: 10px; text-align: center; color:#111111;">High Energy Mind, Stefan-George-Ring 2, 81929 Munich, Germany</p></div>
            <!-- <ul style="display: flex; list-style: none; gap: 30px; justify-content: center; padding: 0; font-size: 10px; width:50%; margin:auto;">
                <li><a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/">Website</a></li>
                <li><a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/impressum/">Legal Notice</a></li>
                <li><a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/datenschutz/">Privacy Policy</a></li>
            </ul>  -->
            <p style="font-size:10px; width:100%; text-align: center;">
                <a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/">Website</a> |  <a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/impressum/">Impressum</a> | <a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/datenschutz/">Datenschutzerklärung</a>
            </p>
        </div>
    </div>
    </div>
</body>
</html>
@endif
