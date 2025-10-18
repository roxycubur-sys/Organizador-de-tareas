<?php

namespace App\Models;

use CodeIgniter\Model;

class TasksModel extends Model
{
    protected $table = 'tasks';

    protected $primaryKey = 'id';

    protected $allowedFields = ['description'];

    protected $returnType = 'App\Entities\TasksEntity';

    protected $useTimestamps = true;

    protected $validationRules = [
        'description' => 'required'
    ];

    protected $validationMessages = [
        'description' => [
            'required' => 'please enter a description'
        ]
    ];

}