<?php
/**
 * Controlador de Contacto - Bonita Shop
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ContactModel;

class ContactController extends Controller
{
    public function index(): void
    {
        $formSuccess = false;
        $formError   = '';
        $oldInput    = [
            'name'    => '',
            'phone'   => '',
            'email'   => '',
            'subject' => trim((string)($_GET['asunto'] ?? '')),
            'message' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $oldInput = [
                'name'    => trim((string)($_POST['name'] ?? '')),
                'phone'   => trim((string)($_POST['phone'] ?? '')),
                'email'   => trim((string)($_POST['email'] ?? '')),
                'subject' => trim((string)($_POST['subject'] ?? 'Consulta general')),
                'message' => trim((string)($_POST['message'] ?? '')),
            ];

            if ($oldInput['name'] === '' || $oldInput['phone'] === '' || $oldInput['message'] === '') {
                $formError = 'Por favor completa tu nombre, teléfono y mensaje para poder responderte.';
            } elseif ($oldInput['email'] !== '' && !filter_var($oldInput['email'], FILTER_VALIDATE_EMAIL)) {
                $formError = 'Por favor ingresa un correo electrónico válido.';
            } else {
                $contactModel = new ContactModel();
                $contactModel->saveInquiry($oldInput);
                $formSuccess = true;
                $oldInput = ['name' => '', 'phone' => '', 'email' => '', 'subject' => '', 'message' => ''];
            }
        }

        $this->render('contact', [
            'currentPage' => 'contacto',
            'pageTitle'   => 'Contacto',
            'formSuccess' => $formSuccess,
            'formError'   => $formError,
            'oldInput'    => $oldInput,
        ]);
    }
}
