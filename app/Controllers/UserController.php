<?php
namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;
use Config\Services;

class UserController extends BaseController
{
    use ResponseTrait;

    // Register (same as before)
    public function register()
    {
        $rules = config('Validation')->signup;

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $data = [
            'name'     => $this->request->getVar('name'),
            'email'    => $this->request->getVar('email'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT)
        ];

        $user = new UserModel();
        $user->save($data);

        return $this->respondCreated(['message' => 'User registered successfully']);
    }

    // Forgot Password - generate token & send email
public function forgotPassword()
{
    $email = $this->request->getVar('email');
    $userModel = new UserModel();
    $user = $userModel->where('email', $email)->first();

    if (!$user) {
        return $this->failNotFound('Email not found');
    }

    // generate token + expiry
    $token = bin2hex(random_bytes(16));
    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

    $userModel->update($user['id'], [
        'reset_token' => $token,
        'reset_expires' => $expires
    ]);

    // Since you are using dummy email, just return token in response
    return $this->respond([
        'message' => 'Use this token to reset password',
        'token'   => $token
    ]);
}

 
    public function resetPassword()
    {
        // Validate input
        $rules = [
            'token' => 'required',
            'newPassword' => 'required|min_length[8]'
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $token = $this->request->getVar('token');
        $newPassword = $this->request->getVar('newPassword');

        $userModel = new UserModel();
        $user = $userModel->where('reset_token', $token)
                          ->where('reset_expires >=', date('Y-m-d H:i:s'))
                          ->first();

        if (!$user) {
            return $this->failNotFound('Invalid or expired token');
        }

        // update password and clear token
        $userModel->update($user['id'], [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'reset_token' => null,
            'reset_expires' => null
        ]);

        return $this->respond(['message' => 'Password reset successfully']);
    }

    // Update password while logged-in / as before (email+current+new)
    public function updatePassword()
    {
        $rules = config('Validation')->updatePassword;

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $email     = $this->request->getVar('email');
        $current   = $this->request->getVar('currentPassword');
        $newPass   = $this->request->getVar('newPassword');

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user || !password_verify($current, $user['password'])) {
            return $this->fail('Current password is incorrect');
        }

        $userModel->update($user['id'], ['password' => password_hash($newPass, PASSWORD_DEFAULT)]);

        return $this->respond(['message' => 'Password updated successfully']);
    }
}
