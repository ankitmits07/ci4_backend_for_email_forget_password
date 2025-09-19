<?php
namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class UserController extends BaseController
{
    use ResponseTrait;

    public function register()
    {
        try {
            
            $rules = config('Validation')->signup;

            if (!$this->validate($rules)) {
                return $this->response->setStatusCode(400)
                                      ->setJSON(['message' => $this->validator->getErrors()]);
            }

            $data = [
                'name'     => $this->request->getVar('name'),
                'email'    => $this->request->getVar('email'),
                'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT)
            ];

            $user = new UserModel();
            $user->save($data);

            return $this->response->setStatusCode(200)
                                  ->setJSON(['message' => 'User registered successfully']);
        } catch (\Exception $e) {
            log_message('error', 'Registration error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)
                                  ->setJSON(['message' => 'Server error occurred during registration']);
        }
    }

    public function forgotPassword()
    { 
        //from here to ....
        $throttler = \Config\Services::throttler();

    
    $email = $this->request->getVar('email');

    $allowed = $throttler->check(md5($email), 1, MINUTE);

    if (!$allowed) {
        return $this->failTooManyRequests('Too many requests. Please try again in a minute.');
    }
    //till here is added for throttling

        try {
            $email = $this->request->getVar('email');
            $userModel = new UserModel();
            $user = $userModel->where('email', $email)->first();

            if (!$user) {
                return $this->response->setStatusCode(404)
                                      ->setJSON(['message' => 'Email not found']);
            }

            $token = bin2hex(random_bytes(4));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $userModel->update($user['id'], [
                'reset_token' => $token,
                'reset_expires' => $expires
            ]);

            return $this->response->setStatusCode(200)
                                  ->setJSON([
                                      'message' => 'Use this token to reset password',
                                      'token'   => $token
                                  ]);
        } catch (\Exception $e) {
            log_message('error', 'Forgot password error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)
                                  ->setJSON(['message' => 'Server error occurred during password reset request']);
        }
    }

    public function resetPassword()
    {
        try {
            $rules = [
                'token' => 'required',
                'newPassword' => 'required|min_length[8]'
            ];

            if (!$this->validate($rules)) {
                return $this->response->setStatusCode(400)
                                      ->setJSON(['message' => $this->validator->getErrors()]);
            }

            $token = $this->request->getVar('token');
            $newPassword = $this->request->getVar('newPassword');

            $userModel = new UserModel();
            $user = $userModel->where('reset_token', $token)
                              ->where('reset_expires >=', date('Y-m-d H:i:s'))
                              ->first();

            if (!$user) {
                return $this->response->setStatusCode(404)
                                      ->setJSON(['message' => 'Invalid or expired token']);
            }

            $userModel->update($user['id'], [
                'password' => password_hash($newPassword, PASSWORD_DEFAULT),
                'reset_token' => null,
                'reset_expires' => null
            ]);

            return $this->response->setStatusCode(200)
                                  ->setJSON(['message' => 'Password reset successfully']);
        } catch (\Exception $e) {
            log_message('error', 'Reset password error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)
                                  ->setJSON(['message' => 'Server error occurred while resetting password']);
        }
    }

    public function updatePassword()
    {
        try {
            $rules = config('Validation')->updatePassword;

            if (!$this->validate($rules)) {
                return $this->response->setStatusCode(400)
                                      ->setJSON(['message' => $this->validator->getErrors()]);
            }

            $email   = $this->request->getVar('email');
            $current = $this->request->getVar('currentPassword');
            $newPass = $this->request->getVar('newPassword');

            $userModel = new UserModel();
            $user = $userModel->where('email', $email)->first();

            if (!$user || !password_verify($current, $user['password'])) {
                return $this->response->setStatusCode(400)
                                      ->setJSON(['message' => 'Current password is incorrect']);
            }

            $userModel->update($user['id'], ['password' => password_hash($newPass, PASSWORD_DEFAULT)]);

            return $this->response->setStatusCode(200)
                                  ->setJSON(['message' => 'Password updated successfully']);
        } catch (\Exception $e) {
            log_message('error', 'Update password error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)
                                  ->setJSON(['message' => 'Server error occurred while updating password']);
        }
    }

    public function contact()
    {
        try {
            $rules = config('Validation')->contactUs;

            if (!$this->validate($rules)) {
                return $this->response->setStatusCode(400)
                                      ->setJSON(['message' => $this->validator->getErrors()]);
            }

            return $this->response->setStatusCode(200)
                                  ->setJSON(['message' => 'Your message has been received. We will contact you soon.']);
        } catch (\Exception $e) {
            log_message('error', 'Contact form error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)
                                  ->setJSON(['message' => 'Server error occurred while processing your message']);
        }
    }
}
