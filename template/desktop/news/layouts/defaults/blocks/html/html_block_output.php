<?php
//We will start to replace Asset attr to Asset Path
//$this->context->html=str_replace("{{asset}}",$this->context->layout_asset,$this->context->html);
//We will start to replace Resource attr to Asset Path
$this->context->html=str_replace("{{resource}}",getenv('RESOURCE_URL'),$this->context->html);

//We will start to replace Asset attr to Asset Path
//$this->context->html=str_replace("{{front_site}}",FRONT_SITE_PATH,$this->context->html);

//We will start to replace Asset attr to Asset Path
if (!empty($_SERVER['REQUEST_URI']))
    $this->context->html=str_replace("{{current_url}}", $_SERVER['REQUEST_URI'], $this->context->html);

// use for gltt
if (!empty($_GET['cid']))
    $this->context->html = str_replace("{{gCID}}", $_GET['cid'], $this->context->html);
if (!empty($_GET['iid']))
    $this->context->html = str_replace("{{gIID}}", $_GET['iid'], $this->context->html);

?>
<?php echo $this->context->html; ?>