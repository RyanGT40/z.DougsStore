<?php
$this_script = 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF'];
if(!isset($_POST['name']) && !isset($_POST['price']) && !is_numeric($_POST['price'])){

             $_POST['name'] = 'error processing request';
             $_POST['price'] = '0.0';

}

        // Setup class
        require_once('paypal/paypal.class.php');  // include the class file
        $p = new paypal_class;             // initiate an instance of the class
        $p->paypal_url = 'https://www.sandbox.paypal.com/cgi-bin/webscr';   // testing paypal url
        //$p->paypal_url = 'https://www.paypal.com/cgi-bin/webscr';     // paypal url


       

      

        // if there is not action variable, set the default action of 'process'
        if (empty($_GET['action'])) $_GET['action'] = 'process';

        switch ($_GET['action']) {

           case 'process':

              $p->add_field('business', 'ryanggfx@gmail.com');
              $p->add_field('return', $this_script.'?action=success');
              $p->add_field('cancel_return', $this_script.'?action=cancel');
              $p->add_field('notify_url', $this_script.'?action=ipn');
              $p->add_field('item_name', $_POST['name']);
              $p->add_field('amount', $_POST['price']);

              $p->submit_paypal_post(); // submit the fields to paypal
              //$p->dump_fields();      // for debugging, output a table of all the fields
              break;

           case 'success':      // Order was successful...

              include_once "includes/header.php";
              echo "<h3> Thank you for your order.</h3>";
              foreach ($_POST as $key => $value) { echo "$key: $value<br>"; }
              include_once "includes/footer.php";
              break;

           case 'cancel':       // Order was canceled...

              include_once "includes/header.php";
              echo "<h3>The order was canceled.</h3>";
              include_once "includes/footer.php";
              break;


              break;

           case 'ipn':          // Paypal is calling page for IPN validation...

              // It's important to remember that paypal calling this script.  There
              // is no output here.  This is where you validate the IPN data and if it's
              // valid, update your database to signify that the user has payed.  If
              // you try and use an echo or printf function here it's not going to do you
              // a bit of good.  This is on the "backend".  That is why, by default, the
              // class logs all IPN data to a text file.

              if ($p->validate_ipn()) {

                 // Payment has been recieved and IPN is verified.  This is where you
                 // update your database to activate or process the order, or setup
                 // the database with the user's order details, email an administrator,
                 // etc.  You can access a slew of information via the ipn_data() array.

                 // Check the paypal documentation for specifics on what information
                 // is available in the IPN POST variables.  Basically, all the POST vars
                 // which paypal sends, which we send back for validation, are now stored
                 // in the ipn_data() array.

                 // For this example, we'll just email ourselves ALL the data.
                 $subject = 'Instant Payment Notification - Recieved Payment';
                 $to = 'ryanggfx@gmail.com';    //  your email
                 $body =  "An instant payment notification was successfully recieved\n";
                 $body .= "from ".$p->ipn_data['payer_email']." on ".date('m/d/Y');
                 $body .= " at ".date('g:i A')."\n\nDetails:\n";

                 foreach ($p->ipn_data as $key => $value) { $body .= "\n$key: $value"; }
                 mail($to, $subject, $body);
              }
              break;

            default:
              include_once "includes/header.php";
              echo "<h3>This page has been accessed in error.</h3>";
              include_once "includes/footer.php";
              break;
         }

?>