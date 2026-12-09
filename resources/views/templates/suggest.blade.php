<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>High energy mind - Suggest an affirmation</title>
</head>

<body style="font-family: Poppins, sans-serif;border: 0;margin: 0;padding: 0;">
    <div class="order-block" style=" width: 600px; margin: 0 auto 0px; /* font-weight: 400; */ ">
        <div class="full-block order-delivery" style=" width: 100%; border-radius: 15px; box-shadow: 0px 10px 50px 0px #1967891a; background: #fdfeff; margin: 5px 0;  overflow: hidden;">
            <!--<div class="log_img" style="background-color: #f8f8f8; padding: 30px;"><h2 style="text-align:center; margin:0; color:#111111;">{{ $options['title'] }}</h2></div>-->

            <div class="pass-block" style="padding: 20px 20px 10px 20px;">
               
                <p style="margin: 5px 0 5px 0; color:#111111;">Subject:</p>    
                <h4 style="text-align: left;color:#111111;margin: 0px 0 10px;font-weight: 400;"><strong>HEM App </strong>Neue Affirmationen eingereicht</h4>
                <hr>

                <p style="margin: 5px 0 5px 0; color:#111111;">From:</p>
                <p style="margin: 5px 0 5px 0; color:#111111;">{{ $options['first_name'] }}</p>
                <p style="margin: 5px 0 5px 0; color:#111111;">{{ $options['sender_email'] }}</p>  
                <hr>

                <!--<h3 style="text-align: left; padding: 20px 0px 0px 0px;  margin: 0px;  font-size: 22px; font-weight: 400; color:#111111;">Hello<span><strong style=""> {{ $options['first_name'] }}</strong></span></h3>-->
                <!-- <p><strong>Email:</strong> <a href="javascript:;">deekersmaeker.nils@gmail.com</a></p> -->
                <p style="text-align: left;padding: 0;font-size: 14px;line-height: 25px;color: #000;margin-top: 0px;margin-bottom: 0; color:#111111;">{!! nl2br($options['message']) !!}</p>

            <div class="app_info" style="padding: 20px 0 0;">
                <p style=" text-align: left; padding: 0; font-size: 15px; line-height: 31px;color: #000; margin-top: 0px; margin-bottom: 0;"><span style="font-weight: 500; color:#111111;">App Version : </span>{{$options['appVersion']??"--"}}</p>
                <p style=" text-align: left; padding: 0; font-size: 15px; line-height: 31px;color: #000; margin-top: 0px; margin-bottom: 0;"><span style="font-weight: 500; color:#111111;">Device :  </span>{{$options['device_name']??"--"}}</p>
                <p style=" text-align: left; padding: 0; font-size: 15px; line-height: 31px;color: #000; margin-top: 0px; margin-bottom: 0;"><span style="font-weight: 500; color:#111111;">User Status :  </span> <span>@if($options['is_subscription'] == '') Free Trial @elseif($options['is_subscription'] == '7days' && $options['subscription_status'] == 'trial')  Premium Code @elseif($options['subscription_status'] == 'gift code')Gift Code @else   {{ucfirst($options['is_subscription'])}}   @endif</span> </p>
                <p style=" text-align: left; padding: 0; font-size: 15px; line-height: 31px;color: #000; margin-top: 0px; margin-bottom: 0;"><span style="font-weight: 500; color:#111111;">User account email : </span>{{ $options['sender_email'] }}</p>
            </div>
            </div>
            <!--    <div>-->
            <!--        <p style="font-size: 10px; text-align: center; color:#111111;">High Energy Mind, Stefan-George-Ring 2, 81929 M체nchen, Deutschland</p>-->
                    
            <!--    </div>-->
            <!--    <ul style="display: flex; list-style: none; gap: 30px; justify-content: center; padding: 0; font-size: 10px; width:50%; margin:auto;">-->
            <!--        <li><a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/">Website</a></li>-->
            <!--        <li><a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/impressum/">Impressum</a></li>-->
            <!--        <li><a style="display: inline-block; padding: 5px; color:#111111;" href="https://highenergymind.app/datenschutz/">Datenschutzerkl채rung</a></li>-->
            <!--    </ul>-->
            <!--<div class="copyright" style=" float: left; width: 97.8%; text-align: center;background: #f2f2f2;color: #000;padding: 12px 8px;font-size: 13px; margin-top: 20px; color:#111111;">Copyrights &copy; High Energy Mind All Rights Reserved</div>-->
        </div>
    </div>
    </div>
</body>
</html>