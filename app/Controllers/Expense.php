<?php

namespace App\Controllers;

use App\Models\ExpenseModel;

class Expense extends BaseController
{
    public function index()
    {
        $model = new ExpenseModel();

        $data['expenses'] = $model
            ->where('user_id', session()->get('user_id'))
            ->findAll();

        return view('expenses/index', $data);
    }

    public function create()
    {
        return view('expenses/create');
    }

    public function store()
    {
        $model = new ExpenseModel();

        $model->save([

    'user_id' => session()->get('user_id'),

    'title'   => $this->request->getPost('title'),

    'category' => $this->request->getPost('category'),

    'amount'  => $this->request->getPost('amount'),

    'date'    => $this->request->getPost('date'),

]);

        return redirect()->to('/expenses');
    }
     public function delete($id)
    {
        $model = new ExpenseModel();

        $model->delete($id);

        return redirect()->to('/expenses');
    }
    public function edit($id)
{
    $model = new ExpenseModel();

    $data['expense'] = $model->find($id);

    return view('expenses/edit', $data);
}
public function update($id)
{
    $model = new ExpenseModel();

    $model->update($id, [
        'title'    => $this->request->getPost('title'),
        'amount'   => $this->request->getPost('amount'),
        'date'     => $this->request->getPost('date'),
        'category' => $this->request->getPost('category'), // ✔ ADD THIS
    ]);

    return redirect()->to('/expenses');
}
}