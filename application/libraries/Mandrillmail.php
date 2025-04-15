<?php

// Import PHPMailer classes into the global namespace
// These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Mandrillmail
{
    private static $_apiKey = "axWU9duKdOsqoTik__Tfyg";

    public $content;
    public $senderName  = GTS_CONFIG_ENV["project_name"];
    // public $senderEmail = 'vendasonline@samaritanosaude.com.br';
    public $receivers   = array();
    public $subject;
    public $headers;
    public $attachment = array();

    public $tags        = array();
    public $metadata    = array('website' => 'ecommerceleve.com');

    private $_mandrill;
    private $_mailSmtp;

    private $_mandrillDefaultMessageParams =
    array(
        'html'          => '',
        'text'          => '',
        'subject'       => '',
        'from_email'    => '',
        'from_name'     => '',
        'to'            => array(
            array(
                'email' => '',
                'name'  => '',
                'type'  => ''
            )
        ),
        // 'headers'       => array('Reply-To' => 'message.reply@example.com'),
        'important'     => true,
        'track_opens'   => true,
        'track_clicks'  => true,
        'tags'          => array('password-resets'),              // an array of string to tag the message with. Stats are accumulated using tags, though we only store the first 100 we see, so this should not be unique or change frequently. Tags should be 50 characters or less. Any tags starting with an underscore are reserved for internal use and will cause errors.
        'metadata'      => array('website' => 'natal.com.br'), // metadata an associative array of user metadata. Mandrill will store this metadata and make it available for retrieval. In addition, you can select up to 10 metadata fields to index and make searchable using the Mandrill search api.
    );


    public function __construct()
    {
        $this->_mailSmtp = new PHPMailer();
    }

    public function fresh(){
        $this->_mailSmtp = new PHPMailer();
    }
        
    public function send()
    {

        if (empty($this->content)) {
            throw new Exception("Out of argument content.", 101);
        }
        if (empty($this->senderName)) {
            throw new Exception("Out of argument senderName.", 102);
        }
        // if (empty($this->senderEmail)) {
        //     throw new Exception("Out of argument senderEmail.", 103);
        // }
        if (empty($this->receivers)) {
            throw new Exception("Out of argument receivers.", 104);
        }
        if (empty($this->subject)) {
            throw new Exception("Out of argument subject.", 105);
        }

        if (!$this->isValidReceivers()) {
            throw new Exception("Invalid Receivers structure.", 108);
        }

        if (!$this->isValidTags()) {
            throw new Exception("Invalid Tags.", 108);
        }

        if (!$this->isValidMetaData()) {
            throw new Exception("Invalid metadata.", 109);
        }
        
        //AQUI
        $GTS_CONFIG_ENV = parse_ini_file('.environment');

        $this->_mailSmtp->isSMTP();                                             // Send using SMTP
        $this->_mailSmtp->CharSet    = $GTS_CONFIG_ENV['mandrill_charset'];              // Charset
        $this->_mailSmtp->Host       = $GTS_CONFIG_ENV['mandrill_host'];                        // Set the SMTP server to send through
        $this->_mailSmtp->SMTPAuth   = $GTS_CONFIG_ENV['mandrill_SMTPAuth'];                                    // Enable SMTP authentication
        $this->_mailSmtp->Username   = $GTS_CONFIG_ENV['mandrill_username'];                   // SMTP username
        $this->_mailSmtp->Password   = $GTS_CONFIG_ENV['mandrill_password'];                          // SMTP password
        $this->_mailSmtp->Email      = $GTS_CONFIG_ENV['mandrill_email'];
        $this->_mailSmtp->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;          // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` also accepted
        $this->_mailSmtp->Port       = $GTS_CONFIG_ENV['mandrill_port'];
        // $this->_mailSmtp->SMTPDebug = 3;                                     // Enable verbose debug output

        
        foreach ($this->attachment as $att) {
            $this->_mailSmtp->addAttachment($att['path']);
        }
        

        //Recipients
        $this->_mailSmtp->setFrom($this->_mailSmtp->Email, $this->senderName);

        foreach ($this->receivers as $receiver) {
            if (isset($receiver['type']) && $receiver['type'] == 'cc') {
                $this->_mailSmtp->addCC($receiver['email']);            // Add a recipient
            } else {
                $this->_mailSmtp->addAddress($receiver['email']);       // Add a recipient
            }
        }
        

        // Content
        $this->_mailSmtp->isHTML(true);                                  // Set email format to HTML
        $this->_mailSmtp->Subject = $this->subject;
        $this->_mailSmtp->Body    = $this->content;
        $this->_mailSmtp->AltBody = strip_tags($this->content);

        
        
        $teste = $this->_mailSmtp->send();
        // die(var_dump($teste));
        return $teste;     
    }

    public function setDefaultParams($params)
    {
        foreach ($params as $key => $param) {
            if (!$this->_searchKey($key))
                throw new Exception("Invalid param in mandrill Dispacher", 110);
        }
    }

    public function isValidReceivers()
    {

        if (empty($this->receivers) || !is_array($this->receivers))
            return false;

        foreach ($this->receivers as $key => $receiver) {
            if (
                !is_array($receiver)       ||
                !isset($receiver['email']) ||
                !isset($receiver['name'])  ||
                !isset($receiver['type'])
            )
                return false;
        }

        return true;
    }

    public function isValidtags()
    {
        if (!is_array($this->tags))
            return false;

        return empty($this->tags) || !$this->isAssocArray($this->tags);
    }

    private function isValidMetaData()
    {
        return empty($this->metadata) || $this->isAssocArray($this->metadata);
    }

    //Verifica se o array é assosiativo
    private function isAssocArray($array)
    {

        if (!is_array($array))
            return false;

        return count(array_filter(array_keys($array), 'is_string')) > 0;
    }

    private function _searchKey($key)
    {
        return array_key_exists($key, $this->_mandrillDefaultMessageParams);
    }
}
