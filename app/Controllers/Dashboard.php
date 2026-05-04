<?php

namespace App\Controllers;

use App\Models\ExpenseModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $expenseModel = new ExpenseModel();

        $userId = session()->get('user_id');

        // 👉 1. GET FILTER FIRST
    $range = $this->request->getGet('range');

$builder = $expenseModel->where('user_id', $userId);

if ($range == 7) {
    $builder->where('date >=', date('Y-m-d', strtotime('-7 days')));
} elseif ($range == 30) {
    $builder->where('date >=', date('Y-m-d', strtotime('-30 days')));
} else {
    $builder->where('MONTH(date)', date('m'))
             ->where('YEAR(date)', date('Y'));
}

// 👉 ALL DATA MUST USE SAME FILTER

$chartData = (clone $builder)
    ->select('DATE(date) as date, SUM(amount) as amount')
    ->groupBy('DATE(date)')
    ->orderBy('date', 'ASC')
    ->findAll();

$categoryData = (clone $builder)
    ->select('category, SUM(amount) as total')
    ->groupBy('category')
    ->findAll();

$totalExpenses = (clone $builder)
    ->selectSum('amount')
    ->first();

$totalRecords = (clone $builder)
    ->countAllResults();

$recentExpenses = $expenseModel
    ->where('user_id', $userId)
    ->orderBy('id', 'DESC')
    ->findAll(5);

    $thisMonth = $expenseModel
    ->selectSum('amount')
    ->where('user_id', $userId)
    ->where('MONTH(date)', date('m'))
    ->where('YEAR(date)', date('Y'))
    ->first();

$data = [
    'total' => $totalExpenses['amount'] ?? 0,
    'month' => $thisMonth['amount'] ?? 0,
    'records' => $totalRecords,
    'recentExpenses' => $recentExpenses,
    'chartData' => $chartData,
    'categoryData' => $categoryData
];


        return view('dashboard', $data);
    }
    
}