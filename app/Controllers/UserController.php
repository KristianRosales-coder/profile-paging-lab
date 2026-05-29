<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $searchKeyword = $this->request->getGet('search');

        // Process File Upload and User Registration Form POST Requests
        if ($this->request->is('post')) {
            
            // Task 02: Validate incoming file attributes and MIME types
            $validationRule = [
                'username' => 'required|min_length[3]',
                'avatar'   => [
                    'uploaded[avatar]',
                    'is_image[avatar]',
                    'mime_in[avatar,image/jpg,image/jpeg,image/png,image/webp]',
                    'max_size[avatar,2048]', // Limit image size to 2MB
                ],
            ];

            if ($this->validate($validationRule)) {
                $file = $this->request->getFile('avatar');

                if ($file->isValid() && ! $file->hasMoved()) {
                    // Task 02: Generate a random name to prevent overwrite conflicts and move file to public/uploads/
                    $newName = $file->getRandomName();
                    $file->move(ROOTPATH . 'public/uploads/', $newName);

                    // Save values directly inside tracking storage table
                    $userModel->save([
                        'username' => $this->request->getPost('username'),
                        'avatar'   => $newName,
                    ]);

                    return redirect()->to('/')->with('success', 'User profile registered successfully.');
                }
            } else {
                return redirect()->to('/')->with('errors', $this->validator->getErrors());
            }
        }

        // Task 03: Paginate User List data returns (Constrained to 5 items per listing page)
        $data = [
            'users' => $userModel->searchUsers($searchKeyword)->paginate(5),
            'pager' => $userModel->pager,
            'search' => $searchKeyword
        ];

        return view('user_profile_view', $data);
    }
}