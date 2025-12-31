<?php

$data = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if($_POST['name'] == '')
        {
                $data = array(
                        'value'=>'Please enter your name.',
                        'msg'=>'failure',
                        'id'=>'#name4'
                );
                echo json_encode($data);
                die;
        }
        
        if($_POST['email'] == '')
        {
                $data = array(
                        'value'=>'Please enter your email.',
                        'msg'=>'failure',
                        'id'=>'#email4'
                );
                echo json_encode($data);
                die;
        }
        else
        {
                if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) === false) {
                        $data = array(
                                'value'=>'Please enter valid email address.',
                                'msg'=>'failure',
                                'id'=>'#email4'
                        );
                        echo json_encode($data);
                        die;
                }       
        }
        if($_POST['phone'] == '')
        {
                $data = array(
                        'value'=>'Please enter your phone number.',
                        'msg'=>'failure',
                        'id'=>'#phone4'
                );
                echo json_encode($data);
                die;
        }
        else
        {
                if(!is_numeric($_POST['phone']))
                {
                        $data = array(
                                'value'=>'Please enter valid phone number.',
                                'msg'=>'failure',
                                'id'=>'#phone4'
                        );
                        echo json_encode($data);
                        die;
                }
                if(strlen($_POST['phone']) > 10 || strlen($_POST['phone']) < 10)
                {
                        $data = array(
                                'value'=>'Please enter 10 digit mobile number.',
                                'msg'=>'failure',
                                'id'=>'#phone4'
                        );
                        echo json_encode($data);
                        die;
                }
        }
    if($_POST['msg'] == '')
        {
                $data = array(
                        'value'=>'Please select your City.',
                        'msg'=>'failure',
                        'id'=>'#msg4'
                );
                echo json_encode($data);
                die;
        }


        ///send mail
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $msg = $_POST['msg'];

                $to = "ashok@acedezines.com";
        //      $to = "team@infasta.com";
                $subject = "Enquiry Details";

                $message = "
                        <!DOCTYPE html>
                        <html>
                        <head>
                        <style>
                                table {
                                    border-collapse: collapse;
                                    width: 100%;
                                }

                                th, td {
                                    text-align: left;
                                    padding: 8px;
                                }

                                tr:nth-child(even){background-color: #f2f2f2}

                                th {
                                    background-color: #4CAF50;
                                    color: white;
                                }
                        </style>
                        </head>
                        <table>
                                <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Message</th>
                                </tr>
                                <tr>
                                        <td>$name</td>
                                        <td>$email</td>
                                        <td>$phone</td>
                                        <td>$msg</td>
                                </tr>
                        </table>
                        </body>
                        </html>
                ";

                // Always set content-type when sending HTML email
                $headers = "MIME-Version: 1.0" . "\r\n";
                $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

                // More headers
                $headers .= "From: <$email>" . "\r\n";
                //$headers .= 'Cc: srisailam@seopace.com' . "\r\n";

                mail($to,$subject,$message,$headers);

                $data = array(
                                'value'=>'Successfuly sent message to us,We will contact you soon.',
                            'msg'=>'success',
                            'id'=>'#msg4'
                        );
                echo json_encode($data);
}
else
{
        $data = array(
                        'value'=>'Something Went Wrong',
                    'msg'=>'failure',
                    'id'=>'#error'
                );
        echo json_encode($data);
}

?>