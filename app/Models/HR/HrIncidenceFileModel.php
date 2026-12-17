<?php

declare(strict_types=1);

namespace App\Models\HR;

use CodeIgniter\Model;

class HrIncidenceFileModel extends Model
{
    protected $table            = 'hr_incidence_files';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['incidence_id', 'file_path', 'original_name'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';
}
