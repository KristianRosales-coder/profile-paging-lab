<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['username', 'avatar'];

    // Optional Search Filter Logic built directly into the data engine
    public function searchUsers($keyword = null)
    {
        if ($keyword) {
            return $this->like('username', $keyword);
        }
        return $this;
    }
}