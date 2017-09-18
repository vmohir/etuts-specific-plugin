<html>
    <head>
        <title>
            <?php echo $email_subject ?>
        </title>
    </head>
    <body style="background:#f3f3ec">
        <div style="width: 550px; margin: 0 auto;">
            <div id="email_container">
                <div id="email_header" style="text-align: center; padding:0 0 0 20px; margin:50px auto 20px auto">
                    <span style="color:#574f36; padding:12px;font-family:tahoma, sans-serif; font-size: 30px; letter-spacing:1px; 
                                -moz-border-radius-topleft:5px; -webkit-border-top-left-radius:5px; 
                                border-top-left-radius:5px;moz-border-radius-topright:5px; -webkit-border-top-right-radius:5px; 
                                border-top-right-radius:5px;">
                        etuts.ir
                    </span>
                </div>
            </div>
            <div style="background: #fff;
                color: #454545;
                line-height: 1.5em;
                border: 1px solid #ddd;
                -webkit-box-shadow: 0 0 20px #ddd;
                box-shadow: 0 0 20px #ddd;">
                <div id="email_content" style="padding:0 20px 20px 20px; font-family: tahoma, sans-serif;">
                    <h1 style="padding:10px 0 15px 0; font-family:tahoma, sans-serif;font-weight:500;font-size:26px;color:#000;border-bottom:1px solid #bbb">
                        <?php echo $email_subject ?>
                    </h1>