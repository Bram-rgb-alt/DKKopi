<?php namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        
        if (! $session->get('isLoggedIn')) {
            
            // 1. Cek apakah permintaan berasal dari AJAX
            if ($request instanceof \CodeIgniter\HTTP\IncomingRequest && $request->isAJAX()) {
                
                // Jika AJAX, kembalikan response JSON 401 (Unauthorized)
                // Ini akan ditangkap oleh blok catch di JavaScript
                $response = service('response');
                $response->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED); // 401
                return $response->setJSON([
                    'status' => 'error', 
                    'message' => 'Sesi berakhir. Silakan refresh halaman dan login kembali.'
                ]);
            }

            // 2. Jika bukan AJAX, lakukan redirect standar
            return redirect()->to('/login')->with('error','Silakan login terlebih dahulu.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nothing
    }
}