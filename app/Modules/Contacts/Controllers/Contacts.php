<?php

namespace Modules\Contacts\Controllers;

use App\Controllers\BaseController;
use Modules\Contacts\Models\Contacts_mdl;
use Modules\Template\Controllers\Template;

class Contacts extends BaseController
{
    public function index(): string
    {
        $data['title']       = "Contact Us in Koparkhairane, Navi Mumbai | " . $this->comp['company3'];
        $data['description'] = "Contact " . $this->comp['company3'] . " in Koparkhairane, Navi Mumbai for a shifting or transport quote. Call or use the form, and see what happens next.";
        $data['type']        = 'ContactPage';
        $data['crumbs']      = ['Contact us'];
        $data['image']       = 'keys-to-new-home';
        $data['page']        = 'contact';
        $data['module']      = 'contacts';
        $data['view_file']   = 'Modules\Contacts\Views\contact';

        return Template::layout2($data);
    }

    /** Website ke saare enquiry forms yahin aate hain aur "bookings" table me save hote hain */
    public function booking()
    {
        $valid = $this->validate([
            'name'    => ['label' => 'Name', 'rules' => 'required|max_length[150]'],
            'phone'   => ['label' => 'Mobile number', 'rules' => 'required|numeric|exact_length[10]'],
            'mfrom'   => ['label' => 'Moving from', 'rules' => 'required|max_length[250]'],
            'mto'     => ['label' => 'Moving to', 'rules' => 'required|max_length[250]'],
            'email'   => ['label' => 'Email', 'rules' => 'permit_empty|valid_email|max_length[150]'],
            'mtype'   => ['label' => 'Service', 'rules' => 'permit_empty|max_length[50]'],
            'date'    => ['label' => 'Moving date', 'rules' => 'permit_empty|valid_date[Y-m-d]'],
            'message' => ['label' => 'Message', 'rules' => 'permit_empty|max_length[300]'],
            'source'  => ['label' => 'Source', 'rules' => 'permit_empty|max_length[50]'],
        ]);

        if (! $valid) {
            return $this->reply(false, implode(' ', $this->validator->getErrors()));
        }

        // Bot ne hidden field bhara ho to save nahi karte
        $saved = $this->request->getPost('website') ? true : (new Contacts_mdl())->saveBooking($this->validator->getValidated());

        return $saved
            ? $this->reply(true, 'Thank you. We have your request and will call you back on the number you gave.')
            : $this->reply(false, 'Your request could not be saved. Please try again or call us.');
    }

    private function reply(bool $ok, string $message)
    {
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['ok' => $ok, 'message' => $message]);
        }
        session()->setFlashdata('message', $message);

        return redirect()->to(site_url('contact'));
    }
}
