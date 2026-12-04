<?php

namespace App\Controllers;

use App\Models\TaskModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Tasks:
 *   GET  /tasks                  public   - every active task, ordered by date
 *   GET  /tasks/new              login    - empty New Task form
 *   POST /tasks/create           login    - validate, then insert
 *   GET  /tasks/edit/{id}        login    - form pre-filled from the database
 *   POST /tasks/update/{id}      login    - validate, then update
 *   POST /tasks/delete/{id}      login    - soft delete (is_archived = 1)
 *
 * The "login" routes are protected by the auth filter in Config/Routes.php,
 * so these methods only ever run for a logged-in user.
 */
class Tasks extends BaseController
{
    protected TaskModel $taskModel;

    public function __construct()
    {
        $this->taskModel = new TaskModel();
        helper(['form', 'url']);
    }

    /**
     * GET /tasks
     */
    public function index()
    {
        return view('tasks/index', [
            'tasks' => $this->taskModel->allByDate(),
            'today' => date('Y-m-d'),
        ]);
    }

    /**
     * GET /tasks/new
     */
    public function new()
    {
        return view('tasks/form', [
            'title'  => 'New Task',
            // Sensible defaults: today, pending.
            'task'   => ['task_date' => date('Y-m-d'), 'status' => 'pending'],
            'errors' => [],
        ]);
    }

    /**
     * POST /tasks/create
     */
    public function create()
    {
        $data = $this->postedTask();

        if (! $this->validateData($data, $this->rules())) {
            return view('tasks/form', [
                'title'  => 'New Task',
                'task'   => $data,
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $this->taskModel->insert($data);

        return redirect()->to('/tasks')
            ->with('success', 'Task "' . $data['title'] . '" was added.');
    }

    /**
     * GET /tasks/edit/{id}
     */
    public function edit(int $id)
    {
        return view('tasks/form', [
            'title'  => 'Edit Task',
            'task'   => $this->findOr404($id),
            'errors' => [],
        ]);
    }

    /**
     * POST /tasks/update/{id}
     */
    public function update(int $id)
    {
        $this->findOr404($id);
        $data = $this->postedTask();

        if (! $this->validateData($data, $this->rules())) {
            return view('tasks/form', [
                'title'  => 'Edit Task',
                'task'   => ['id' => $id] + $data,
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $this->taskModel->update($id, $data);

        return redirect()->to('/tasks')
            ->with('success', 'Task "' . $data['title'] . '" was updated.');
    }

    /**
     * POST /tasks/delete/{id}
     *
     * Soft delete: the row is kept and marked as archived, so it can be
     * recovered from the database if it was removed by mistake.
     */
    public function delete(int $id)
    {
        $task = $this->findOr404($id);

        $this->taskModel->archive($id);

        return redirect()->to('/tasks')
            ->with('success', 'Task "' . $task['title'] . '" was deleted (archived).');
    }

    /**
     * Validation rules shared by New and Edit.
     */
    private function rules(): array
    {
        return [
            'title' => [
                'label'  => 'Title',
                'rules'  => 'required|min_length[3]|max_length[150]',
            ],
            'task_date' => [
                'label'  => 'Task Date',
                'rules'  => 'required|valid_date[Y-m-d]',
                'errors' => ['valid_date' => 'The {field} must be a real date (YYYY-MM-DD).'],
            ],
            'status' => [
                'label'  => 'Status',
                'rules'  => 'required|in_list[' . implode(',', array_keys(TaskModel::STATUSES)) . ']',
                'errors' => ['in_list' => 'Please choose Pending, In Progress, or Done.'],
            ],
        ];
    }

    /**
     * Reads ONLY the expected fields from the form (is_archived, id and
     * created_at can never be set this way).
     */
    private function postedTask(): array
    {
        return [
            'title'     => trim((string) $this->request->getPost('title')),
            'task_date' => trim((string) $this->request->getPost('task_date')),
            'status'    => (string) $this->request->getPost('status'),
        ];
    }

    /**
     * Active task or a 404 page (archived tasks count as not found).
     */
    private function findOr404(int $id): array
    {
        $task = $this->taskModel->findActive($id);

        if ($task === null) {
            throw PageNotFoundException::forPageNotFound('Task not found.');
        }

        return $task;
    }
}
