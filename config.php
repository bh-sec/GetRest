<?php

require('stripe-php-master/init.php');
$publishableKey="YOUR_STRIPE_PUBLISHABLE_KEY";

$secretKey='YOUR_PASSWORD_HERE';
\Stripe\Stripe::setApiKey($secretKey);

?>