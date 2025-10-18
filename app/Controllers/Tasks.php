<?php

namespace App\Controllers;

use App\Models\TasksModel;
use App\Entities\TasksEntity;
use CodeIgniter\Controller;

class Tasks extends BaseController
{
    private $model;

    public function __construct()
    {
        $this->model = new \App\Models\TasksModel();
    }

    public function index()
    {  

        $data = $this->model->findAll();

        return view('Tasks/index.php', ['tasks' => $data]);
    }

    public function show($id)
    {
       $tasks = $this->getTasksOr404($id);

        return view('Tasks/show', [
            'tasks' => $tasks
        ]);
    }

    public function new()
    {
        $tasks = new TasksEntity;

        return view('Tasks/new', [
            'tasks' => $tasks
        ]);
    }

    public function create()
    {
        $tasks = new TasksEntity($this->request->getPost());

        if ($this->model->insert($tasks)) {

            return redirect()->to("/tasks/show/" . $this->model->getInsertID())
                             ->with('info', 'Tasks created successfully');
    
        } else {  

            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->model->errors())
                             ->with('warning', 'Invalid data');
                            
        }

    }

    public function edit($id) 
    {
        $tasks = $this->getTasksOr404($id);

        return view('Tasks/edit', [
            'tasks' => $tasks
        ]);
    }

    public function update($id) 
    {
        $tasks = $this->getTasksOr404($id);

       $tasks->fill($this->request->getPost());

       if (! $tasks->hasChanged()) { 

            return redirect()->back()
                            ->with('warning', 'Nothing to update')
                            ->withInput();
       }
       
       if ($this->model->save($tasks)) {
       

           return redirect()->to("/tasks/show/$id")
                        ->with('info', 'Tasks updated successfully');
   
       } else {

            return redirect()->back()
                             ->with('errors', $this->model->errors())
                             ->with('warning', 'Invalid data')
                             ->withInput();
       }
    }

    public function delete($id) 
    {
        $model = new TasksModel();

        if ($this->request->getMethod(true) === 'POST' || $this->request->getMethod(true) === 'DELETE') { 
            
            $model->delete($id);

            return redirect()->to('/tasks')
                             ->with('info', 'Tasks deleted');
        }

        $tasks = $model->find($id);

        if (!$tasks) {

            throw new \CodeIgniter\Exceptions\PageNotFoundException("Tasks with id $id not found");
        }

        return view('Tasks/delete', [ 
            'tasks' => $tasks
        ]);
    }

    private function getTasksOr404($id)
    {
       $tasks = $this->model->find($id);

       if ($tasks === null) {

            throw new \CodeIgniter\Exceptions\PageNotFoundException("Tasks with id $id not found");

       }

       return $tasks;
    }
}