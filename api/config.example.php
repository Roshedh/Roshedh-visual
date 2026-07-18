<?php
// SMTP configuration details for local/production mail transmissions
return [
    'smtp_host' => 'smtp.gmail.com',         // SMTP server host (e.g., smtp.gmail.com)
    'smtp_auth' => true,                     // Enable/disable SMTP authentication
    'smtp_username' => 'your_email@gmail.com', // SMTP account username
    'smtp_password' => 'your_app_password',   // SMTP account password (or Gmail App Password)
    'smtp_secure' => 'tls',                  // Secure protocol: 'tls' or 'ssl'
    'smtp_port' => 587,                      // Port: 587 (TLS), 465 (SSL)
    'to_email' => 'roshrosh881@gmail.com',   // Recipient email address
];
