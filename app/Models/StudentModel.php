<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table            = 'students';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields = ['name', 'email', 'course'];

    protected $useTimestamps = false;
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'name'   => 'required|min_length[2]|max_length[100]',
        'email'  => 'required|valid_email|max_length[100]',
        'course' => 'required|min_length[2]|max_length[100]',
    ];

    protected $validationMessages = [
        'name'  => ['required' => 'Name is required.'],
        'email' => ['required' => 'Email is required.', 'valid_email' => 'Enter a valid email.'],
    ];
}