<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Core\Paginator;
use App\Core\Validator;
use App\Models\Course;
use App\Models\Note;

class NoteController extends Controller
{
    private function formData(): array
    {
        return [
            'course_id'    => $this->post('course_id'),
            'title'        => $this->post('title'),
            'content'      => $this->post('content'),
            'resource_url' => $this->post('resource_url'),
        ];
    }

    private function validate(array $d, int $userId): Validator
    {
        $v = new Validator($d);
        $v->required('title', 'Title')->maxLength('title', 150, 'Title')
          ->required('content', 'Note')->maxLength('content', 10000, 'Note')
          ->required('course_id', 'Course')
          ->maxLength('resource_url', 500, 'Link')->url('resource_url', 'Link');

        if ($d['course_id'] !== '' && !(new Course())->ownedBy((int) $d['course_id'], $userId)) {
            $v->addError('course_id', 'Choose one of your courses.');
        }
        return $v;
    }

    private function saveAttachment(int $userId): ?array
    {
        if (!isset($_FILES['attachment']) || ($_FILES['attachment']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $file = $_FILES['attachment'];
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')) {
            Flash::add('danger', 'The attachment could not be uploaded. Please try again.');
            $this->redirect('/notes');
        }
        if ((int) $file['size'] > 10 * 1024 * 1024) {
            Flash::add('danger', 'Attachments must be 10 MB or smaller.');
            $this->redirect('/notes');
        }
        $original = basename((string) $file['name']);
        $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $allowed = [
            'pdf' => ['application/pdf'], 'txt' => ['text/plain'], 'md' => ['text/plain', 'text/markdown'],
            'csv' => ['text/plain', 'text/csv', 'application/csv', 'application/vnd.ms-excel'],
            'doc' => ['application/msword', 'application/CDFV2', 'application/octet-stream'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
            'xls' => ['application/vnd.ms-excel', 'application/CDFV2', 'application/octet-stream'],
            'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
            'ppt' => ['application/vnd.ms-powerpoint', 'application/CDFV2', 'application/octet-stream'],
            'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip'],
            'png' => ['image/png'], 'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'], 'gif' => ['image/gif'], 'webp' => ['image/webp'],
        ];
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($allowed[$extension]) || !in_array($mime, $allowed[$extension], true)) {
            Flash::add('danger', 'Unsupported file type. Upload a PDF, Office document, text/CSV file, or image.');
            $this->redirect('/notes');
        }
        $directory = BASE_DIR . '/storage/uploads/notes/' . $userId;
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            Flash::add('danger', 'The upload folder is not writable.');
            $this->redirect('/notes');
        }
        $stored = bin2hex(random_bytes(20)) . '.' . $extension;
        if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $stored)) {
            Flash::add('danger', 'Could not save the uploaded file.');
            $this->redirect('/notes');
        }
        return [
            'attachment_path' => 'storage/uploads/notes/' . $userId . '/' . $stored,
            'attachment_name' => mb_substr($original, 0, 255),
            'attachment_mime' => $mime,
            'attachment_size' => (int) $file['size'],
        ];
    }

    private function removeAttachment(?array $note): void
    {
        if ($note && !empty($note['attachment_path'])) {
            $path = BASE_DIR . '/' . $note['attachment_path'];
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    public function downloadAttachment(int $id): void
    {
        $userId = $this->userId();
        $note = (new Note())->find($id, $userId) ?? $this->notFound();
        if (empty($note['attachment_path'])) {
            $this->notFound();
        }
        $path = BASE_DIR . '/' . $note['attachment_path'];
        if (!is_file($path)) {
            $this->notFound();
        }
        $name = str_replace(["\r", "\n", '"'], '', (string) $note['attachment_name']);
        header('Content-Type: ' . ($note['attachment_mime'] ?: 'application/octet-stream'));
        header('Content-Length: ' . filesize($path));
        header("Content-Disposition: attachment; filename=\"$name\"; filename*=UTF-8''" . rawurlencode($name));
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }

    public function index(): void
    {
        $userId = $this->userId();
        $notes  = new Note();
        $f      = ['q' => $this->query('q'), 'course_id' => (int) $this->query('course')];

        $pager = Paginator::make($notes->count($userId, $f), (int) $this->query('page', '1'), (int) config('per_page'));
        $rows  = $notes->search($userId, $f, $pager['perPage'], $pager['offset']);

        $this->view('notes/index', [
            'title'    => 'Notes and resources',
            'notes'    => $rows,
            'pager'    => $pager,
            'f'        => $f,
            'courses'  => (new Course())->options($userId),
            'filtered' => ($f['q'] !== '' || $f['course_id'] > 0),
        ]);
    }

    public function show(int $id): void
    {
        $userId = $this->userId();
        $note   = (new Note())->find($id, $userId) ?? $this->notFound();
        $this->view('notes/show', ['title' => $note['title'], 'note' => $note]);
    }

    public function create(): void
    {
        $userId  = $this->userId();
        $courses = (new Course())->options($userId);
        if ($courses === []) {
            Flash::add('info', 'Add a course first. Notes are kept under a course.');
            $this->redirect('/courses/create');
        }
        $this->view('notes/form', ['title' => 'Add a note', 'note' => null, 'courses' => $courses]);
    }

    public function store(): void
    {
        $userId = $this->userId();
        $d = $this->formData();
        $v = $this->validate($d, $userId);
        if ($v->fails()) {
            $this->backWithErrors($v, $d, '/notes/create');
        }
        $d['course_id'] = (int) $d['course_id'];
        $d += $this->saveAttachment($userId) ?? [];
        $id = (new Note())->create($userId, $d);
        Flash::add('success', 'Note saved.');
        $this->redirect("/notes/$id");
    }

    public function edit(int $id): void
    {
        $userId = $this->userId();
        $note   = (new Note())->find($id, $userId) ?? $this->notFound();
        $this->view('notes/form', [
            'title'   => 'Edit note',
            'note'    => $note,
            'courses' => (new Course())->options($userId),
        ]);
    }

    public function update(int $id): void
    {
        $userId = $this->userId();
        $notes  = new Note();
        $notes->find($id, $userId) ?? $this->notFound();

        $d = $this->formData();
        $v = $this->validate($d, $userId);
        if ($v->fails()) {
            $this->backWithErrors($v, $d, "/notes/$id/edit");
        }
        $d['course_id'] = (int) $d['course_id'];
        $uploaded = $this->saveAttachment($userId);
        $oldAttachment = null;
        if ($uploaded !== null) {
            $d += $uploaded;
            $oldAttachment = $notes->find($id, $userId);
        } else {
            $existing = $notes->find($id, $userId);
            $d['attachment_path'] = $existing['attachment_path'] ?? null;
            $d['attachment_name'] = $existing['attachment_name'] ?? null;
            $d['attachment_mime'] = $existing['attachment_mime'] ?? null;
            $d['attachment_size'] = $existing['attachment_size'] ?? null;
        }
        $notes->update($id, $userId, $d);
        if ($uploaded !== null) {
            $this->removeAttachment($oldAttachment);
        }
        Flash::add('success', 'Note updated.');
        $this->redirect("/notes/$id");
    }

    public function destroy(int $id): void
    {
        $userId = $this->userId();
        $notes  = new Note();
        $note   = $notes->find($id, $userId) ?? $this->notFound();
        $this->removeAttachment($note);
        $notes->delete($id, $userId);
        Flash::add('success', 'Note "' . $note['title'] . '" was deleted.');
        $this->redirect('/notes');
    }
}
