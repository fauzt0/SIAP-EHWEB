<?php

namespace App\Controllers\HR;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class WorkerDocumentController extends BaseHrController
{
    /**
     * Descarga segura de un documento del expediente digital.
     */
    public function downloadDocument(int $documentId)
    {
        $docModel = new \App\Models\HR\HrDocumentModel();
        $document = $docModel->find($documentId);

        if (!$document) {
            throw PageNotFoundException::forPageNotFound('Documento no encontrado.');
        }

        $filePath = $this->resolveStoredFile((string) $document->file_path);
        if ($filePath === null) {
            $safePath = esc((string) $document->file_path);

            return $this->response
                ->setStatusCode(404)
                ->setHeader('Content-Type', 'text/html; charset=UTF-8')
                ->setBody(
                    '<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Archivo no disponible</title></head><body>'
                    . '<p>El archivo del expediente no está en el servidor (ruta: '
                    . $safePath
                    . '). Vuelve a subirlo desde el expediente del trabajador.</p></body></html>'
                );
        }

        $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';
        $action   = $this->request->getGet('action') === 'view' ? 'inline' : 'attachment';
        $name     = basename($filePath);

        return $this->response
            ->setHeader('Content-Type', $mimeType)
            ->setHeader('Content-Disposition', $action . '; filename="' . $name . '"')
            ->setBody((string) file_get_contents($filePath));
    }

    private function resolveStoredFile(string $relative): ?string
    {
        $rel = ltrim($relative, '/');
        $candidates = [
            WRITEPATH . 'uploads/' . $rel,
            WRITEPATH . $rel,
            FCPATH . $rel,
            FCPATH . 'uploads/' . $rel,
        ];
        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    public function deleteDocument(int $documentId): ResponseInterface
    {
        $this->assertAjaxPost();

        $docModel = new \App\Models\HR\HrDocumentModel();
        $document = $docModel->find($documentId);
        if (! $document) {
            $this->setOutputError('Documento no encontrado.');
            return $this->jsonWithCsrf($this->outputData);
        }

        if (! $docModel->delete($documentId)) {
            $this->setOutputError('No se pudo eliminar el documento.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $this->activityLogModel->logActivity(
            'delete_worker_document',
            'Eliminó documento ID ' . $documentId . ' del perfil ' . (int) $document->profile_id
        );
        $this->setOutputSuccess('Documento eliminado correctamente.');

        return $this->jsonWithCsrf($this->outputData);
    }

    public function restoreDocument(int $documentId): ResponseInterface
    {
        $this->assertAjaxPost();

        $docModel = new \App\Models\HR\HrDocumentModel();
        $document = $docModel->withDeleted()->find($documentId);
        if (! $document) {
            $this->setOutputError('Documento no encontrado.');
            return $this->jsonWithCsrf($this->outputData);
        }

        if (! $docModel->withDeleted()->update($documentId, ['deleted_at' => null])) {
            $this->setOutputError('No se pudo restaurar el documento.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $this->activityLogModel->logActivity(
            'restore_worker_document',
            'Restauró documento ID ' . $documentId . ' del perfil ' . (int) $document->profile_id
        );
        $this->setOutputSuccess('Documento restaurado correctamente.');

        return $this->jsonWithCsrf($this->outputData);
    }

    public function updateDocument(int $documentId): ResponseInterface
    {
        $this->assertAjaxPost();

        $docModel = new \App\Models\HR\HrDocumentModel();
        $oldDoc   = $docModel->find($documentId);

        if (! $oldDoc) {
            $this->setOutputError('Documento no encontrado.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $data = [
            'document_type_id' => $this->request->getPost('document_type_id'),
            'notes'            => $this->request->getPost('notes'),
        ];

        $newFile = $this->request->getFile('document_file');
        if ($newFile && $newFile->isValid() && ! $newFile->hasMoved()) {
            $uploadPath = WRITEPATH . 'uploads/hr/documents/' . $oldDoc->profile_id;
            if (! is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $newName = $newFile->getRandomName();
            $newFile->move($uploadPath, $newName);
            $data['file_path'] = 'hr/documents/' . $oldDoc->profile_id . '/' . $newName;

            $oldFullPath = WRITEPATH . 'uploads/' . $oldDoc->file_path;
            if (file_exists($oldFullPath) && is_file($oldFullPath)) {
                unlink($oldFullPath);
            }
        }

        if (! $docModel->update($documentId, $data)) {
            $this->setOutputError('No se pudo actualizar el documento.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $this->activityLogModel->logActivity(
            'update_worker_document',
            'Actualizó documento ID ' . $documentId . ' del perfil ' . (int) $oldDoc->profile_id
        );
        $this->setOutputSuccess('Documento actualizado correctamente.');

        return $this->jsonWithCsrf($this->outputData);
    }

    public function addDocumentAjax(int $profileId): ResponseInterface
    {
        $this->assertAjaxPost();

        $file = $this->request->getFile('document_file');
        if (! $file || ! $file->isValid()) {
            $this->setOutputError('Archivo no válido.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $typeId = $this->request->getPost('document_type_id');
        $notes  = $this->request->getPost('notes');
        $uploadPath = WRITEPATH . 'uploads/hr/documents/' . $profileId;

        if (! is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $newName = $file->getRandomName();
        if (! $file->move($uploadPath, $newName)) {
            $this->setOutputError('Error al mover el archivo físico.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $relative = 'hr/documents/' . $profileId . '/' . $newName;
        $docModel = new \App\Models\HR\HrDocumentModel();
        $docId    = $docModel->insert([
            'profile_id'       => $profileId,
            'document_type_id' => ! empty($typeId) ? (int) $typeId : null,
            'file_path'        => $relative,
            'notes'            => $notes,
        ]);

        if (! $docId) {
            $this->setOutputError('No se pudo guardar el documento.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $typeModel = new \App\Models\HR\HrDocumentTypeModel();
        $typeName  = $typeModel->find($typeId)->name ?? 'Otro';

        $this->activityLogModel->logActivity(
            'upload_worker_document',
            'Subió documento ID ' . (int) $docId . ' (' . $typeName . ') al perfil ' . $profileId
        );

        $this->setOutputSuccess('Documento subido correctamente.');
        $this->outputData['document'] = [
            'id'        => (int) $docId,
            'type_name' => $typeName,
            'notes'     => $notes,
            'file_path' => $relative,
            'created_at'=> date('Y-m-d H:i:s'),
        ];

        return $this->jsonWithCsrf($this->outputData);
    }
}
