<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
    <title>{{ $mailData['title'] }}</title>
</head>

<body style="font-family: 'DM Sans', sans-serif; border: 0; margin: 0; padding: 0;">
    <div class="order-block" style="width: 600px; margin: 0 auto 0px; font-weight: 400;">
        <div class="full-block order-delivery" style="width: 100%; float: left; border-radius:10px;
    box-shadow: 0px 1px 5px 1px #d8d5d5; border: 1px solid #fff; padding: 0; background: #fff; margin: 5px 0; overflow: hidden;">
           <div class="log_img" style="text-align: center; padding: 40px 0; background-color: #fff;">
    <img src="https://manish.parastechnologies.in/blackstone/resources/images/logo-blackstone.png" style="max-width: 180px; height: auto;">
</div>

            <div class="pass-block" style="
    text-align: center;
    padding: 30px 0 0px 0;
    ">
            
            </div>
            <div class="email-block-full" style="
    padding: 0 11px;
    margin-top: 5px;
    ">
                <h3 style="text-align: left;
    padding: 0px 12px 10px 10px;
    margin: 0px;
    font-size:19px;
    font-weight: 400;">Hi<span><strong> {{ $mailData['first_name'] }},</strong></span></h3>
                <!-- <p><strong>Email:</strong> <a href="javascript:;">deekersmaeker.nils@gmail.com</a></p> -->
                <p style="
    text-align: left;
    padding: 0 18px 0 12px;
    font-size: 15px;
    line-height:28px;
    color: #000;
    margin-top: 0px;
    margin-bottom: 0; font-weight: bold;
    ">Welcome to Blackstone! </p>


                <p style="text-align: left;
    padding: 16px 18px 5px 12px;
    font-size: 15px;
    line-height: 31px;
    color: #000;
    margin-top: 0px;
    margin-bottom:0px;">Your One-Time Password (OTP) for email verification is:</p>

<p style="text-align: left;
padding: 0px 18px 0px 12px;
font-size: 15px;
line-height:28px;
color: #000;
margin-top: 0px;
margin-bottom: 8px;"><strong>{{ $mailData['token'] }}</strong></p>


<p style="text-align: left;
padding: 0px 18px 16px 12px;
font-size: 15px;
line-height: 31px;
color: #000;
margin-top: 0px;
margin-bottom:0px;">Please enter this code in the app to verify your email address. </p>

<p style="text-align: left;
padding: 10px 18px 0 12px;
font-size: 15px;
line-height:24px;
color: #000;
margin-top: 0px;
margin-bottom: 0px;"><strong>Thank you,  </strong> </p>
<p style="text-align: left;
padding: 0 18px 0 12px;
font-size: 15px;
line-height:25px;
color: #000;
margin-top: 0px;
margin-bottom: 8px;">The Blackstone Team</p>

</div>
    <div class="copyright" style="
    float: left;
    width: 97.8%;
    text-align: center;
    background: rgb(19, 19, 19);
    color: #fff;
    padding: 16px 8px;
    font-size: 13px;
    margin-top:18px;
    font-weight: 600;
    ">© Blackstone. All Rights Reserved.</div>
        </div>
    </div>
    </div>
</body>
</html>
