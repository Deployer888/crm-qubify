<?php

namespace App\Controllers;

class LandingPage extends App_Controller {

    function __construct() {
        parent::__construct();
    }

    public function index() {
        // Directly render the landing page view without authentication
        return view('landing_page/index');
    }

    public function privacy() {
        // Directly render the landing page view without authentication
        return view('privacy/privacy_and_policy_crm');
    }
}