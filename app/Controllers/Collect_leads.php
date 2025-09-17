<?php

namespace App\Controllers;

use App\Libraries\ReCAPTCHA;

class Collect_leads extends App_Controller {

    function __construct() {
        parent::__construct();
    }

    function index($source_id = 0, $ownder_id = 0) {
        // Check if embedded form is enabled
        if (!get_setting("enable_embedded_form_to_get_leads")) {
            show_404();
        }

        validate_numeric_value($source_id);
        validate_numeric_value($ownder_id);

        $view_data['topbar'] = false;
        $view_data['left_menu'] = false;

        $view_data["currency_dropdown"] = $this->_get_currency_dropdown_select2_data();

        //get custom fields
        $view_data["custom_fields"] = $this->Custom_fields_model->get_details(array("show_in_embedded_form" => true))->getResult();
        $view_data["lead_source_id"] = $source_id;
        $view_data["lead_owner_id"] = $ownder_id;

        return $this->template->rander("collect_leads/index", $view_data);
    }

    // save external lead
    function save() {

        // Check if lead creation from public form is allowed
        if (!get_setting("can_create_lead_from_public_form")) {
            show_404();
        }
        
        // Basic validation first
        $this->validate_submitted_data(array(
            "lead_source_id" => "numeric",
            "lead_owner_id" => "numeric",
            "email" => "valid_email"
        ));

        $is_embedded_form = $this->request->getPost("is_embedded_form");

        // STEP 1: Verify reCAPTCHA v3
        $recaptchaToken = $this->request->getPost('g-recaptcha-response');
        
        // Check if token exists
        if (empty($recaptchaToken)) {
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Security verification required. Please ensure JavaScript is enabled.'
            ]);
        }

        $page_url = $this->request->getPost("page_url");
        $site = '';
        
        // Check if URL contains 'growzify'
        if (strpos($page_url, 'growzify') !== false) {
            $site = 'growzify';
        }
        // Check if URL contains 'qubify' 
        elseif (strpos($page_url, 'qubify') !== false) {
            $site = 'qubify';
        }

        // // Verify the token
        $recaptchaVerification = $this->verifyRecaptchaV3($recaptchaToken, $site);
        
        if (!$recaptchaVerification['success']) {
            log_message('warning', 'reCAPTCHA v3 verification failed: ' . json_encode($recaptchaVerification));
            
            return $this->response->setJSON([
                'success' => false, 
                'message' => $recaptchaVerification['message']
            ]);
        }

        // Log successful verification with score
        log_message('info', 'reCAPTCHA v3 verification successful. Score: ' . $recaptchaVerification['score']);

        // STEP 2: Additional spam checks
        
        // Check honeypot field (if you add it to your form)
        // $honeypot = $this->request->getPost('website');
        // if (!empty($honeypot)) {
        //     log_message('warning', 'Honeypot field filled - potential bot submission');
        //     // Silently reject without informing the bot
        //     return $this->response->setJSON(['success' => true, 'message' => 'Thank you for your submission.']);
        // }

        // Check submission time (if you add timestamp to your form)
        // $formLoadTime = $this->request->getPost('form_load_time');
        // if (!empty($formLoadTime)) {
        //     $currentTime = time();
        //     $timeDiff = $currentTime - intval($formLoadTime);
            
        //     // If form was submitted in less than 3 seconds, likely a bot
        //     if ($timeDiff < 3) {
        //         log_message('warning', 'Form submitted too quickly - potential bot submission. Time: ' . $timeDiff . ' seconds');
        //         return $this->response->setJSON([
        //             'success' => false, 
        //             'message' => 'Please take a moment to fill out the form properly.'
        //         ]);
        //     }
        // }

        // STEP 3: Rate limiting check
        $ip = $this->request->getIPAddress();
        if (!$this->checkRateLimit($ip)) {
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Too many submissions. Please try again later.'
            ]);
        }

        // Check for embedded form reCAPTCHA (legacy support)
        if ($is_embedded_form) {
            $ReCAPTCHA = new ReCAPTCHA();
            $ReCAPTCHA->validate_recaptcha();
        }

        // STEP 4: Process the form data (existing code)
        $email = $this->request->getPost('email');
        $company_name = $this->request->getPost('company_name');
        $first_name = $this->request->getPost('first_name');
        $last_name = $this->request->getPost('last_name');
        $uname = $this->request->getPost('uname');

        if (!$first_name && !$last_name && $uname) {
            $name_parts = explode(' ', trim($uname), 2);
            if (count($name_parts) == 2) {
                $first_name = trim($name_parts[0]);
                $last_name = trim($name_parts[1]);
            } else {
                $first_name = trim($uname);
                $last_name = '';
            }
        }

        $leads_data = array(
            "company_name" => $company_name,
            "address" => $this->request->getPost('address'),
            "page_name" => $this->request->getPost('page_name'),
            "page_url" => $this->request->getPost('page_url'),
            "message" => $this->request->getPost('message'),
            "uname" => $this->request->getPost('uname'),
            "city" => $this->request->getPost('city'),
            "state" => $this->request->getPost('state'),
            "zip" => $this->request->getPost('zip'),
            "country" => $this->request->getPost('country'),
            "phone" => $this->request->getPost('phone'),
            "solution" => $this->request->getPost('solution'),
            "budget" => $this->request->getPost('budget'),
            "website" => $this->request->getPost('website'),
            "lead_type" => $this->request->getPost('form_type'),
            "quote_website" => $this->request->getPost('quote_website'),
            "is_lead" => 1,
            "lead_status_id" => $this->Lead_status_model->get_first_status(),
            "lead_source_id" => $this->request->getPost("lead_source_id"),
            "created_date" => get_current_utc_time(),
            "owner_id" => $this->request->getPost("lead_owner_id") ? $this->request->getPost("lead_owner_id") : 1
        );

        if ($company_name) {
            $leads_data["type"] = "organization";
        } else {
            $leads_data["type"] = "person";
            $leads_data["company_name"] = $this->request->getPost('uname');
        }

        $leads_data = clean_data($leads_data);

        $lead_id = $this->Clients_model->ci_save($leads_data);
        if (!$lead_id) {
            return $this->response->setJSON(['success' => false, 'message' => app_lang('error_occurred')]);
        }

        save_custom_fields("leads", $lead_id, 1, "staff");

        $lead_contact_id = null;

        // Create or update contact
        if ($first_name || $last_name || $email) {
            if ($email && $this->Users_model->is_email_exists(trim($email))) {
                $lead_contact_id = $this->Users_model->gett_user_id_by_email(trim($email));
                
                $update_user_data = array(
                    "client_id" => $lead_id,
                    "user_type" => "lead",
                    "is_primary_contact" => 1
                );
                
                if ($first_name) {
                    $update_user_data["first_name"] = $first_name;
                }
                if ($last_name) {
                    $update_user_data["last_name"] = $last_name;
                }
                
                $update_user_data = clean_data($update_user_data);
                
                if (!$this->Users_model->ci_save($update_user_data, $lead_contact_id)) {
                    return $this->response->setJSON(['success' => false, 'message' => app_lang('error_occurred')]);
                }
            } else {
                $lead_contact_data = array(
                    "first_name" => $first_name,
                    "last_name" => $last_name,
                    "client_id" => $lead_id,
                    "user_type" => "lead",
                    "email" => trim($email),
                    "created_at" => get_current_utc_time(),
                    "is_primary_contact" => 1
                );

                $lead_contact_data = clean_data($lead_contact_data);
                
                $lead_contact_id = $this->Users_model->ci_save($lead_contact_data);
                
                if (!$lead_contact_id) {
                    return $this->response->setJSON(['success' => false, 'message' => app_lang('error_occurred')]);
                }
            }
        }

        // Update clients table with user_id
        if ($lead_contact_id) {
            $client_update_data = array(
                "user_id" => $lead_contact_id
            );
            
            if (!$this->Clients_model->ci_save($client_update_data, $lead_id)) {
                return $this->response->setJSON(['success' => false, 'message' => app_lang('error_occurred')]);
            }
        }

        //$this->send_lead_notification_to_sales_team($lead_id, $leads_data, $email);
        log_notification("lead_created", array("lead_id" => $lead_id), "0");
        $this->send_email_notifications($lead_id, $leads_data, $email, $first_name, $last_name);

        // Return appropriate response based on settings
        $after_submit_action_of_public_lead_form = get_setting("after_submit_action_of_public_lead_form");
        $after_submit_action_of_public_lead_form_redirect_url = get_setting("after_submit_action_of_public_lead_form_redirect_url");
        
        if ($is_embedded_form || $after_submit_action_of_public_lead_form === "json") {
            return $this->response->setJSON(['success' => true, 'message' => app_lang('lead_created')]);
        } else if ($after_submit_action_of_public_lead_form === "text") {
            echo app_lang('lead_created');
        } else if ($after_submit_action_of_public_lead_form === "redirect" && $after_submit_action_of_public_lead_form_redirect_url) {
            app_redirect($after_submit_action_of_public_lead_form_redirect_url, true);
        }
    }

    /**
     * Enhanced reCAPTCHA v3 verification with detailed response
     * 
     * @param string $token The reCAPTCHA token from frontend
     * @param float $minScore Minimum score threshold (0.0 - 1.0)
     * @param string $expectedAction Expected action name
     * @return array Verification result with success status, message, and score
     */
    private function verifyRecaptchaV3($token, $site, $minScore = 0.5, $expectedAction = 'contact_form') {

        if($site == 'qubify'){
            $secretKey = '6Ld5MHcrAAAAAPCzcPGlRNmVv5zzVKO6NZw7lkKj';
        }
        elseif($site == 'growzify'){
            $secretKey = '6Lcjr6QrAAAAAIOYI2fxPrL0YoKmSAaklUpBbJPG';
        }

        if (empty($secretKey)) {
            log_message('error', 'reCAPTCHA secret key not configured properly');
            return [
                'success' => false,
                'message' => 'Security configuration error. Please contact support.',
                'score' => 0
            ];
        }
        
        // Prepare the verification request
        $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret' => $secretKey,
            'response' => $token,
            'remoteip' => $this->request->getIPAddress()
        ];
        
        // Use cURL for better error handling
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $verifyUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($response === false || $httpCode !== 200) {
            log_message('error', 'Failed to connect to reCAPTCHA service. HTTP Code: ' . $httpCode);
            return [
                'success' => false,
                'message' => 'Unable to verify security check. Please try again.',
                'score' => 0
            ];
        }
        
        $responseData = json_decode($response, true);
        if (!$responseData) {
            log_message('error', 'Invalid response from reCAPTCHA service');
            return [
                'success' => false,
                'message' => 'Security verification error. Please try again.',
                'score' => 0
            ];
        }
        
        // Check if verification was successful
        if (!($responseData['success'] ?? false)) {
            $errorCodes = $responseData['error-codes'] ?? [];
            log_message('warning', 'reCAPTCHA verification failed. Errors: ' . implode(', ', $errorCodes));
            
            // Provide user-friendly error messages
            $errorMessage = 'Security verification failed.';
            if (in_array('timeout-or-duplicate', $errorCodes)) {
                $errorMessage = 'Verification timeout. Please refresh and try again.';
            } elseif (in_array('invalid-input-response', $errorCodes)) {
                $errorMessage = 'Invalid security token. Please refresh the page.';
            }
            
            return [
                'success' => false,
                'message' => $errorMessage,
                'score' => 0
            ];
        }
        
        $score = $responseData['score'] ?? 0;
        $action = $responseData['action'] ?? '';
        
        // Verify the action matches
        // if ($action !== $expectedAction) {
        //     log_message('warning', "reCAPTCHA action mismatch. Expected: {$expectedAction}, Got: {$action}");
        //     return [
        //         'success' => false,
        //         'message' => 'Security verification mismatch. Please try again.',
        //         'score' => $score
        //     ];
        // }
        
        // Check if score meets threshold
        if ($score < $minScore) {
            log_message('warning', "reCAPTCHA score too low. Score: {$score}, Required: {$minScore}");
            return [
                'success' => false,
                'message' => 'Suspicious activity detected. Please try again or contact support.',
                'score' => $score
            ];
        }
        
        return [
            'success' => true,
            'message' => 'Verification successful',
            'score' => $score
        ];
    }

    /**
     * Simple rate limiting implementation
     * 
     * @param string $ip IP address
     * @param int $maxAttempts Maximum attempts allowed
     * @param int $timeWindow Time window in seconds
     * @return bool True if within limits, false if exceeded
     */
    private function checkRateLimit($ip, $maxAttempts = 5, $timeWindow = 3600) {
        $cache = \Config\Services::cache();
        $cacheKey = 'lead_submission_' . md5($ip);
        
        // Get current attempts
        $attempts = $cache->get($cacheKey) ?? [];
        
        // Remove old attempts outside the time window
        $currentTime = time();
        $attempts = array_filter($attempts, function($timestamp) use ($currentTime, $timeWindow) {
            return ($currentTime - $timestamp) < $timeWindow;
        });
        
        // Check if limit exceeded
        if (count($attempts) >= $maxAttempts) {
            log_message('warning', "Rate limit exceeded for IP: {$ip}");
            return false;
        }
        
        // Add current attempt
        $attempts[] = $currentTime;
        
        // Save back to cache
        $cache->save($cacheKey, $attempts, $timeWindow);
        
        return true;
    }

    private function send_email_notifications($lead_id, $leads_data, $user_email, $first_name, $last_name) {
        // Load email service using CodeIgniter 4 syntax
        $email = \Config\Services::email();
        
        $admin_email = "chitranshu@qubifytech.com";
        $user_name = trim($first_name . ' ' . $last_name) ?: $leads_data['uname'] ?: 'User';
        
        // From address and name
        $from_email = 'sales@qubifytech.com';
        $from_name = 'CRM Qubifytech';
        
        // 1. Send notification to admin
        try {
            $email->clear();
            $email->setFrom($from_email, $from_name);
            $email->setTo($admin_email);
            $email->setSubject('🎯 New Lead Alert - ID: ' . $lead_id);
            
            $admin_message = $this->prepare_admin_email_content($lead_id, $leads_data, $user_name);
            $email->setMessage($admin_message);
            
            if ($email->send()) {
                log_message('info', 'Admin email notification sent successfully for lead ID: ' . $lead_id);
            } else {
                log_message('error', 'Failed to send admin email: ' . $email->printDebugger());
            }
        } catch (Exception $e) {
            // Log error but don't stop execution
            log_message('error', 'Failed to send admin email notification: ' . $e->getMessage());
        }
        
        // 2. Send confirmation to user (if email provided)
        if ($user_email) {
            try {
                $email->clear();
                $email->setFrom($from_email, $from_name);
                $email->setTo($user_email);
                $email->setSubject('🎉 Thank You for Your Inquiry - Reference #' . $lead_id);
                
                $user_message = $this->prepare_user_email_content($lead_id, $leads_data, $user_name);
                $email->setMessage($user_message);
                
                if ($email->send()) {
                    log_message('info', 'User confirmation email sent successfully to: ' . $user_email . ' for lead ID: ' . $lead_id);
                } else {
                    log_message('error', 'Failed to send user email: ' . $email->printDebugger());
                }
            } catch (Exception $e) {
                // Log error but don't stop execution
                log_message('error', 'Failed to send user email notification: ' . $e->getMessage());
            }
        }
    }

    private function prepare_admin_email_content($lead_id, $leads_data, $user_name) {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>New Lead Notification</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f8fafc; }
                .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 40px 30px; text-align: center; }
                .header h1 { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
                .header p { font-size: 16px; opacity: 0.9; }
                .content { padding: 40px 30px; }
                .lead-id-badge { display: inline-block; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 8px 16px; border-radius: 20px; font-weight: 600; font-size: 14px; margin-bottom: 30px; }
                .info-grid { display: grid; gap: 20px; margin-bottom: 30px; }
                .info-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; }
                .info-label { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; margin-bottom: 4px; }
                .info-value { font-size: 16px; font-weight: 500; color: #1e293b; word-wrap: break-word; }
                .message-card { background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); border-radius: 12px; padding: 25px; margin: 20px 0; }
                .message-card .info-label { color: #8b4513; }
                .message-card .info-value { color: #5d2701; font-style: italic; line-height: 1.7; }
                .priority-info { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
                .contact-info { background: linear-gradient(135deg, #d299c2 0%, #fef9d7 100%); }
                .location-info { background: linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%); }
                .business-info { background: linear-gradient(135deg, #fdbb2d 0%, #22c1c3 100%); }
                .footer { background: #1e293b; color: white; padding: 25px 30px; text-align: center; }
                .footer p { font-size: 14px; opacity: 0.8; }
                .timestamp { background: #e2e8f0; padding: 15px; border-radius: 8px; text-align: center; margin-top: 20px; font-size: 14px; color: #64748b; }
                .cta-button { display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; margin: 20px 0; }
                @media (max-width: 600px) {
                    .header, .content, .footer { padding: 20px 15px; }
                    .header h1 { font-size: 24px; color: #000; }
                    .info-card { padding: 15px; }
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1 style="color: #000">🎯 New Lead Alert</h1>
                    <p style="color: #000">A new potential customer has shown interest</p>
                </div>
                
                <div class="content">
                    <div class="lead-id-badge" style="color: #000">Lead #' . $lead_id . '</div>
                    
                    <div class="info-grid">
                        <div class="info-card priority-info">
                            <div class="info-label">👤 Contact Person</div>
                            <div class="info-value">' . htmlspecialchars($user_name) . '</div>
                        </div>';
        
        if (!empty($leads_data['company_name'])) {
            $html .= '
                        <div class="info-card business-info">
                            <div class="info-label">🏢 Company</div>
                            <div class="info-value">' . htmlspecialchars($leads_data['company_name']) . '</div>
                        </div>';
        }
        
        if (!empty($leads_data['phone'])) {
            $html .= '
                        <div class="info-card contact-info">
                            <div class="info-label">📞 Phone</div>
                            <div class="info-value">' . htmlspecialchars($leads_data['phone']) . '</div>
                        </div>';
        }
        
        // Location section
        $location_parts = array();
        if (!empty($leads_data['address'])) $location_parts[] = htmlspecialchars($leads_data['address']);
        if (!empty($leads_data['city'])) $location_parts[] = htmlspecialchars($leads_data['city']);
        if (!empty($leads_data['state'])) $location_parts[] = htmlspecialchars($leads_data['state']);
        if (!empty($leads_data['country'])) $location_parts[] = htmlspecialchars($leads_data['country']);
        
        if (!empty($location_parts)) {
            $html .= '
                        <div class="info-card location-info">
                            <div class="info-label">📍 Location</div>
                            <div class="info-value">' . implode(', ', $location_parts) . '</div>
                        </div>';
        }
        
        if (!empty($leads_data['solution'])) {
            $html .= '
                        <div class="info-card business-info">
                            <div class="info-label">💼 Solution Interest</div>
                            <div class="info-value">' . htmlspecialchars($leads_data['solution']) . '</div>
                        </div>';
        }
        
        if (!empty($leads_data['budget'])) {
            $html .= '
                        <div class="info-card priority-info">
                            <div class="info-label">💰 Budget</div>
                            <div class="info-value">' . htmlspecialchars($leads_data['budget']) . '</div>
                        </div>';
        }
        
        $html .= '
                    </div>';
        
        if (!empty($leads_data['message'])) {
            $html .= '
                    <div class="message-card">
                        <div class="info-label">💬 Customer Message</div>
                        <div class="info-value">"' . nl2br(htmlspecialchars($leads_data['message'])) . '"</div>
                    </div>';
        }
        
        if (!empty($leads_data['page_url'])) {
            $html .= '
                    <div class="info-card">
                        <div class="info-label">🌐 Source Page</div>
                        <div class="info-value"><a href="' . htmlspecialchars($leads_data['page_url']) . '" style="color: #3b82f6; text-decoration: none;">' . htmlspecialchars($leads_data['page_url']) . '</a></div>
                    </div>';
        }
        
        $html .= '
                    <div class="timestamp">
                        ⏰ Received on ' . date('F j, Y \a\t g:i A', strtotime($leads_data['created_date'])) . '
                    </div>
                </div>
                
                <div class="footer">
                    <p>🚀 Lead Management System | QubifyTech</p>
                    <p>Act fast - respond to leads within 5 minutes for 10x better conversion!</p>
                </div>
            </div>
        </body>
        </html>';
        
        return $html;
    }

    private function prepare_user_email_content($lead_id, $leads_data, $user_name) {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Thank You - We\'ve Received Your Inquiry</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f8fafc; }
                .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 50px 30px; text-align: center; position: relative; overflow: hidden; }
                .header::before { content: ""; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: url("data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="4"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); animation: float 20s infinite linear; }
                @keyframes float { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }
                .header-icon { font-size: 48px; margin-bottom: 16px; display: block; }
                .header h1 { font-size: 32px; font-weight: 700; margin-bottom: 8px; position: relative; z-index: 1; }
                .header p { font-size: 18px; opacity: 0.9; position: relative; z-index: 1; }
                .content { padding: 50px 40px; }
                .greeting { font-size: 20px; color: #1e293b; margin-bottom: 25px; font-weight: 600; }
                .message-highlight { background: linear-gradient(135deg, #fef3c7 0%, #fcd34d 20%, #fef3c7 100%); border-left: 4px solid #f59e0b; padding: 25px; border-radius: 8px; margin: 30px 0; }
                .reference-box { background: linear-gradient(135deg, #ede9fe 0%, #c7d2fe 100%); border-radius: 16px; padding: 25px; text-align: center; margin: 30px 0; }
                .reference-label { font-size: 14px; color: #6366f1; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
                .reference-id { font-size: 28px; font-weight: 700; color: #4338ca; font-family: "Courier New", monospace; }
                .user-message-section { background: #f8fafc; border-radius: 12px; padding: 25px; margin: 25px 0; border: 1px solid #e2e8f0; }
                .user-message-title { font-size: 16px; font-weight: 600; color: #475569; margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }
                .user-message-content { font-size: 16px; color: #64748b; font-style: italic; line-height: 1.7; background: white; padding: 20px; border-radius: 8px; border-left: 3px solid #3b82f6; }
                .steps-section { margin: 40px 0; }
                .steps-title { font-size: 20px; font-weight: 600; color: #1e293b; margin-bottom: 20px; text-align: center; }
                .step { display: flex; align-items: flex-start; gap: 15px; margin-bottom: 20px; padding: 20px; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius: 12px; }
                .step-number { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; flex-shrink: 0; }
                .step-content h4 { color: #1e293b; font-weight: 600; margin-bottom: 4px; }
                .step-content p { color: #64748b; font-size: 14px; }
                .contact-info { background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border-radius: 12px; padding: 25px; margin: 30px 0; text-align: center; }
                .contact-info h3 { color: #059669; margin-bottom: 10px; }
                .contact-info p { color: #065f46; }
                .footer { background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white; padding: 40px 30px; text-align: center; }
                .footer-logo { font-size: 24px; font-weight: 700; margin-bottom: 10px; }
                .footer p { font-size: 14px; opacity: 0.8; margin-bottom: 5px; }
                .social-links { margin-top: 20px; }
                .social-links a { color: white; text-decoration: none; margin: 0 10px; opacity: 0.8; transition: opacity 0.3s; }
                .social-links a:hover { opacity: 1; }
                @media (max-width: 600px) {
                    .header, .content, .footer { padding: 30px 20px; }
                    .header h1 { font-size: 28px; }
                    .greeting { font-size: 18px; }
                    .step { flex-direction: column; text-align: center; }
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <span class="header-icon">🎉</span>
                    <h1 style="color: #000">Thank You!</h1>
                    <p style="color: #000">We\'ve received your inquiry and we\'re excited to help</p>
                </div>
                
                <div class="content">
                    <div class="greeting">
                        Hello ' . htmlspecialchars($user_name) . '! 👋
                    </div>
                    
                    <p style="font-size: 16px; color: #64748b; margin-bottom: 25px;">
                        Thank you for reaching out to us! We\'re thrilled that you\'re considering our services and we appreciate the time you took to share your requirements with us.
                    </p>
                    
                    <div class="reference-box">
                        <div class="reference-label">Your Reference Number</div>
                        <div class="reference-id">#' . $lead_id . '</div>
                        <p style="font-size: 14px; color: #6366f1; margin-top: 8px;">Keep this for your records</p>
                    </div>';
        
        if (!empty($leads_data['message'])) {
            $html .= '
                    <div class="user-message-section">
                        <div class="user-message-title">
                            <span>📝</span> Your Message to Us:
                        </div>
                        <div class="user-message-content">
                            "' . nl2br(htmlspecialchars($leads_data['message'])) . '"
                        </div>
                    </div>';
        }
        
        $html .= '
                    <div class="steps-section">
                        <h3 class="steps-title">What happens next?</h3>
                        
                        <div class="step">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h4>Review & Analysis</h4>
                                <p>Our expert team will carefully review your requirements and prepare a customized approach for your needs.</p>
                            </div>
                        </div>
                        
                        <div class="step">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h4>Personal Contact</h4>
                                <p>One of our specialists will reach out to you within 24-48 hours to discuss your project in detail.</p>
                            </div>
                        </div>
                        
                        <div class="step">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h4>Tailored Proposal</h4>
                                <p>We\'ll provide you with a comprehensive proposal tailored specifically to your business objectives.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="message-highlight">
                        <strong>⚡ Quick Response Guarantee:</strong> We understand that timing is crucial for your business. Our team prioritizes new inquiries and you can expect to hear from us very soon!
                    </div>
                    
                    <div class="contact-info">
                        <h3>Need immediate assistance?</h3>
                        <p>Feel free to reach out to us directly if you have any urgent questions or would like to schedule a call at your convenience.</p>
                    </div>
                    
                    <p style="font-size: 16px; color: #1e293b; margin-top: 30px; text-align: center; font-weight: 500;">
                        We\'re looking forward to working with you and helping bring your vision to life! 🚀
                    </p>
                </div>
                
                <div class="footer">
                    <div class="footer-logo" style="color: #000">QubifyTech</div>
                    <p style="color: #000">Transforming Ideas into Digital Reality</p>
                    <p style="color: #000">Your success is our mission</p>
                </div>
            </div>
        </body>
        </html>';
        
        return $html;
    }


    // NEW: Function to send email notification to Sales team
    private function send_lead_notification_to_sales_team($lead_id, $lead_data , $email) {
        try {
            // Step 1: Get Sales team from rise_team table
            $db = \Config\Database::connect();
            
            $team_query = $db->table('rise_team')
                            ->select('members')
                            ->where('title', 'Sales')
                            ->get();
            
            if ($team_query->getNumRows() == 0) {
                log_message('error', 'Sales team not found in rise_team table');
                return false;
            }
            
            $team_row = $team_query->getRow();
            $member_ids = $team_row->members; // e.g., "2,12,10,9"
            
            if (empty($member_ids)) {
                log_message('error', 'No members found in Sales team');
                return false;
            }
            
            // Step 2: Convert comma-separated IDs to array
            $member_ids_array = explode(',', $member_ids);
            $member_ids_array = array_map('trim', $member_ids_array); // Remove whitespace
            
            // Step 3: Get email addresses of team members
            $users_query = $db->table('rise_users')
                            ->select('email, first_name, last_name')
                            ->whereIn('id', $member_ids_array)
                            ->where('email !=', '')
                            ->get();
            
            if ($users_query->getNumRows() == 0) {
                log_message('error', 'No valid email addresses found for Sales team members');
                return false;
            }
            
            $sales_team_emails = $users_query->getResult();

            $lead_email = $email;
            // if (!empty($lead_data['user_id'])) {
            //     $user_email_query = $db->table('rise_users')
            //         ->select('email')
            //         ->where('id', $lead_data['user_id'])
            //         ->get();
                
            //     if ($user_email_query->getNumRows() > 0) {
            //         $user_email_row = $user_email_query->getRow();
            //         $lead_email = $user_email_row->email;
            //     }
            // } elseif (!empty($lead_data['email'])) {
            //     // Fallback to email from lead_data if no user_id
            //     $lead_email = $lead_data['email'];
            // }
            
            // Step 4: Prepare email content
            $lead_name = !empty($lead_data['company_name']) ? $lead_data['company_name'] : $lead_data['uname'];
            $lead_email = !empty($lead_email) ? $lead_email : 'Not provided';
            $lead_phone = !empty($lead_data['phone']) ? $lead_data['phone'] : 'Not provided';
            $lead_message = !empty($lead_data['message']) ? $lead_data['message'] : 'No message provided';
            
            $email_subject = "New Lead Created - " . $lead_name;
            
            $email_body = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #4CAF50; color: white; padding: 15px; text-align: center; }
                    .content { background-color: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
                    .field { margin: 10px 0; }
                    .label { font-weight: bold; color: #555; }
                    .value { margin-left: 10px; }
                    .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>New Lead Notification</h2>
                    </div>
                    <div class='content'>
                        <p>A new lead has been created in the system. Here are the details:</p>
                        
                        <div class='field'>
                            <span class='label'>Lead ID:</span>
                            <span class='value'>#" . $lead_id . "</span>
                        </div>
                        
                        <div class='field'>
                            <span class='label'>Name/Company:</span>
                            <span class='value'>" . htmlspecialchars($lead_name) . "</span>
                        </div>
                        
                        <div class='field'>
                            <span class='label'>Email:</span>
                            <span class='value'>" . htmlspecialchars($lead_email) . "</span>
                        </div>
                        
                        <div class='field'>
                            <span class='label'>Phone:</span>
                            <span class='value'>" . htmlspecialchars($lead_phone) . "</span>
                        </div>
                        
                        <div class='field'>
                            <span class='label'>Source Page:</span>
                            <span class='value'>" . htmlspecialchars($lead_data['page_name']) . "</span>
                        </div>
                        
                        <div class='field'>
                            <span class='label'>Page URL:</span>
                            <span class='value'><a href='" . htmlspecialchars($lead_data['page_url']) . "'>" . htmlspecialchars($lead_data['page_url']) . "</a></span>
                        </div>
                        
                        <div class='field'>
                            <span class='label'>Message:</span>
                            <span class='value'>" . nl2br(htmlspecialchars($lead_message)) . "</span>
                        </div>
                        
                        <div class='field'>
                            <span class='label'>Created Date:</span>
                            <span class='value'>" . date('Y-m-d H:i:s') . "</span>
                        </div>
                    </div>
                    <div class='footer'>
                        <p>Please follow up with this lead as soon as possible.</p>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            // Step 5: Load email service (CodeIgniter 4)
            $email = \Config\Services::email();
            
            // The email configuration will be automatically loaded from your Email.php config file
            // No need to manually configure since you have it in environment variables
            
            // Step 6: Send email to each team member
            foreach ($sales_team_emails as $team_member) {
                $email->clear();
                
                $email->setFrom(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
                // $email->setTo('karan@qubifytech.com');
                $email->setTo($team_member->email);
                $email->setSubject($email_subject);
                
                // Personalize the email
                $personalized_body = str_replace('{{member_name}}', $team_member->first_name . ' ' . $team_member->last_name, $email_body);
                $email->setMessage($personalized_body);
                
                // Send email
                if (!$email->send()) {
                    log_message('error', 'Failed to send lead notification email to: ' . $team_member->email . ' - Error: ' . $email->printDebugger());
                } else {
                    log_message('info', 'Lead notification email sent successfully to: ' . $team_member->email);
                }
            }
            
            return true;
            
        } catch (Exception $e) {
            log_message('error', 'Error sending lead notification emails: ' . $e->getMessage());
            return false;
        }
    }

    function lead_html_form_code_modal_form() {
        $lead_html_form_code = view("collect_leads/lead_html_form_code");
        $view_data['lead_html_form_code'] = $lead_html_form_code;

        return $this->template->view('collect_leads/lead_html_form_code_modal_form', $view_data);
    }

    function embedded_code_modal_form() {
        $embedded_code = "<iframe width='768' height='360' src='" . get_uri("collect_leads") . "' frameborder='0'></iframe>";
        $view_data['embedded'] = $embedded_code;
        $view_data['sources'] = $this->Lead_source_model->get_details()->getResult();
        $view_data['owners'] = $this->Users_model->get_all_where(array("user_type" => "staff", "deleted" => 0, "status" => "active"))->getResult();

        return $this->template->view('collect_leads/embedded_code_modal_form', $view_data);
    }
}

/* End of file Collect_leads.php */
/* Location: ./app/controllers/Collect_leads.php */