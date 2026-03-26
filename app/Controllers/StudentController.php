<?php

namespace App\Controllers;

use App\Models\StudentModel;

class StudentController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new StudentModel();
    }

    // LIST
    public function index()
    {
        $data['students'] = $this->model->findAll();
        return view('students/index', $data);
    }

    // SHOW CREATE FORM
    public function create()
    {
        return view('students/create');
    }

    // STORE NEW RECORD
    public function store()
    {
        $data = [
            'name'   => $this->request->getPost('name'),
            'email'  => $this->request->getPost('email'),
            'course' => $this->request->getPost('course'),
        ];

        if (!$this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/students')->with('success', 'Student added successfully!');
    }

    // SHOW EDIT FORM
    public function edit($id)
    {
        $data['student'] = $this->model->find($id);
        if (!$data['student']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Student #$id not found.");
        }
        return view('students/edit', $data);
    }

    // UPDATE RECORD
    public function update($id)
    {
        $data = [
            'name'   => $this->request->getPost('name'),
            'email'  => $this->request->getPost('email'),
            'course' => $this->request->getPost('course'),
        ];

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/students')->with('success', 'Student updated successfully!');
    }

    // SOFT DELETE
    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/students')->with('success', 'Student deleted successfully!');
    }
}