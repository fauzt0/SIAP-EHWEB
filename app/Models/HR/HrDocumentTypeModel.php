<?php

namespace App\Models\HR;

use CodeIgniter\Model;

class HrDocumentTypeModel extends Model
{
    protected $table            = 'hr_cat_document_types';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'description', 'is_required'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules      = [
        'name' => 'required|max_length[100]'
    ];
}
