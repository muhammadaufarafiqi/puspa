<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama','email','password','role'];

    public function findByEmail($email)
    {
        return $this->where('email', $email)->first();
    }
}