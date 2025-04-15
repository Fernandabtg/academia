<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Smtpmail {


    private $host  = "172.16.1.77";
    private $debug = 0;
    private $auth  = false;
    private $port  = 587;

    private $pass  = "";

    private $mail = null;

    public function __construct() {

        // $this->mail = new PHPMailer();
        // $this->mail->IsSMTP();
        // $this->mail->CharSet    = 'UTF-8';
        // $this->mail->Host       = $this->host;   // SMTP server example
        // $this->mail->SMTPDebug  = $this->debug;   // enables SMTP debug information (for testing)
        // $this->mail->SMTPAuth   = $this->auth;   // enable SMTP authentication
        // $this->mail->Port       = $this->port;   // set the SMTP port for the GMAIL server
        // $this->mail->Username   = $this->user;   // SMTP account username example
        // $this->mail->Password   = $this->pass;   // SMTP account password example

    
        // $this->mail->isHTML(true);

    }

    public function send($to = [], $subject, $messageHtml ){

        if(empty($to)){
            return;
        }

        foreach ($to as $key => $to_email) {
            $this->mail->addAddress($to_email);     // Add a recipient
        }

        $this->mail->Subject = $subject;
        $this->mail->Body    = $messageHtml;

        try {

            $this->mail->send();

        } catch(Exception $e){
            die(var_dump($e));
        }
    }
}
