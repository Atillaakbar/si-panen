<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * This is the "Satpam" check. It runs BEFORE the controller is executed.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1. Panggil service session
        $session = session();

        // 2. Periksa apakah session 'logged_in' TIDAK ADA atau bernilai FALSE
        // Tanda seru (!) artinya "not" atau "tidak".
        if (!$session->get('logged_in')) {
            // 3. Jika tidak ada, paksa user kembali ke halaman login
            return redirect()->to('/login');
        }

        // 4. Jika session 'logged_in' ADA, maka tidak melakukan apa-apa (user diizinkan lewat).
    }

    /**
     * This method runs AFTER the controller has executed.
     * We don't need to do anything here for auth checking.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return mixed
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Kosongkan saja, karena kita tidak perlu melakukan apa-apa setelah halaman ditampilkan.
    }
}
