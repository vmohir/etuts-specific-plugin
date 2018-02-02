<?php 
function email_template_header($email_subject) {
    return '
    <html>
    <head>
        <title>
            '. $email_subject . '
        </title>
    </head>
    <body>
        <div style="width: 550px; margin: 0 auto;">
            <div style="background: #fff;
                color: #454545;
                line-height: 1.5em;
                border: 1px solid #ddd;
                -webkit-box-shadow: 0 0 20px #ddd;
                box-shadow: 0 0 20px #ddd;">
                <div id="email_content" style="padding:0 20px 20px 20px; font-family: tahoma, sans-serif;">
                    <h1 style="padding:10px 0 15px 0; font-family:tahoma, sans-serif;font-weight:500;font-size:26px;color:#000;border-bottom:1px solid #bbb;text-align:center">
                        '. $email_subject . '
                    </h1>
                    <div style="direction: rtl" dir="rtl">
    ';
}
