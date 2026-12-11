<?php

namespace Modules\Contacts\Models;

use CodeIgniter\Model;

class Contacts_mdl extends Model
{
    public function saveBooking(array $form): bool
    {
        $row = [
            'name'     => $form['name'],
            'phone'    => $form['phone'],
            'email'    => $form['email'] ?? '',
            'mfrom'    => $form['mfrom'],
            'mto'      => $form['mto'],
            'mtype'    => $form['mtype'] ?? '',
            'date'     => ($form['date'] ?? '') ?: null,
            'msg'      => $form['message'] ?? '',
            'category' => $form['source'] ?? '', // kis form se aaya
            'timestamp' => date('Y-m-d H:i:s'),
        ];

        if (! $this->db->table('bookings')->insert($row)) {
            return false;
        }
        $this->notifyAdmin($row);

        return true;
    }

    /** app/Config/Email.php me fromEmail, recipients aur SMTP bharne par chalu hota hai */
    private function notifyAdmin(array $row): void
    {
        $config = config('Email');
        if ($config->fromEmail === '' || $config->recipients === '') {
            return;
        }

        $body = '';
        foreach (array_filter($row) as $label => $value) {
            $body .= esc(ucfirst($label)) . ': <b>' . esc($value) . '</b><br>';
        }

        $email = service('email');
        $email->setFrom($config->fromEmail, $config->fromName);
        $email->setTo($config->recipients);
        $email->setSubject('New booking enquiry');
        $email->setMailType('html');
        $email->setMessage($body);

        if (! $email->send()) {
            log_message('error', 'Booking notification email could not be sent.');
        }
    }
}
