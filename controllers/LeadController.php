<?php

class LeadController extends Controller
{
  
    public function store()
    {
        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        $errors = [];

        if ($name === '') {
            $errors[] = 'Please enter your full name.';
        }

        if ($email === '' || !validate_email($email)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if ($phone !== '' && !validate_phone($phone)) {
            $errors[] = 'Please enter a valid phone number.';
        }

        if ($subject === '') {
            $errors[] = 'Please select a subject.';
        }

        if ($message === '') {
            $errors[] = 'Please type your message.';
        }

        if (!empty($errors)) {
            set_flash('contact', implode(' ', $errors), 'error');

            set_flash('old', [
                'name'    => $name,
                'email'   => $email,
                'phone'   => $phone,
                'subject' => $subject,
                'message' => $message,
            ]);

            $this->redirect('/contact-us#contact-form', 303);
        }

        try {
            Lead::create([
                'name'       => $name,
                'email'      => $email,
                'phone'      => $phone !== '' ? $phone : null,
                'subject'    => $subject,
                'message'    => $message,
                'source_url' => site_url('/contact-us'),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500),
            ]);

            set_flash('contact', 'Thank you! Your message has been sent. Our team will contact you soon.', 'success');
        } catch (Throwable $exception) {
            set_flash('contact', 'Sorry, something went wrong. Please try again later.', 'error');
        }

        $this->redirect('/contact-us#contact-form', 303);
    }
}
