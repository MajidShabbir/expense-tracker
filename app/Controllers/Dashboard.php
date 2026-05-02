<?php

namespace App\Controllers;

use App\Models\ExpenseModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $expenseModel = new ExpenseModel();

        $userId = session()->get('user_id');

        // TOTAL EXPENSE AMOUNT
        $totalExpenses = $expenseModel
            ->selectSum('amount')
            ->where('user_id', $userId)
            ->first();

        // THIS MONTH EXPENSE
        $thisMonth = $expenseModel
            ->selectSum('amount')
            ->where('user_id', $userId)
            ->where('MONTH(date)', date('m'))
            ->where('YEAR(date)', date('Y'))
            ->first();


        // TOTAL RECORDS
        $totalRecords = $expenseModel
            ->where('user_id', $userId)
            ->countAllResults();
            $recentExpenses = $expenseModel
    ->where('user_id', $userId)
    ->orderBy('id', 'DESC')
    ->findAll(5);


$chartData = $expenseModel
    ->select('DATE(date) as expense_date, SUM(amount) as total')
    ->where('user_id', $userId)
    ->groupBy('DATE(date)')
    ->orderBy('expense_date', 'ASC')
    ->findAll();

        $data = [

            'total' => $totalExpenses['amount'] ?? 0,

            'month' => $thisMonth['amount'] ?? 0,

            'records' => $totalRecords,

    'recentExpenses' => $recentExpenses,
        'chartData' => $chartData




        ];

        return view('dashboard', $data);
    }
    
}