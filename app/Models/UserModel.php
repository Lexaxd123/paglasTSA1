<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Wraps the `users` table (one demo user).
 * password holds only a password_hash() value, never the real password.
 */
class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['username', 'full_name', 'email', 'password'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}
