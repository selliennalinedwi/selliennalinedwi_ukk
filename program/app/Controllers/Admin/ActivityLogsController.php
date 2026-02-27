<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\UserModel;

class ActivityLogsController extends BaseController
{
    protected ActivityLogModel $logs;
    protected UserModel $users;

    public function __construct()
    {
        helper(['form']);
        $this->logs = new ActivityLogModel();
        $this->users = new UserModel();
    }

    public function index()
    {
        $builder = $this->logs->select('activity_logs.*, users.name as user_name')
            ->join('users', 'users.id = activity_logs.user_id', 'left')
            ->orderBy('activity_logs.id', 'DESC');

        $userId = $this->request->getGet('user_id');
        $action = $this->request->getGet('action');
        $from = $this->request->getGet('from');
        $to = $this->request->getGet('to');

        if ($userId) {
            $builder->where('activity_logs.user_id', $userId);
        }
        if ($action) {
            $builder->like('activity_logs.action', $action);
        }
        if ($from) {
            $builder->where('activity_logs.created_at >=', $from);
        }
        if ($to) {
            $builder->where('activity_logs.created_at <=', $to);
        }

        $data = [
            'logs'  => $builder->findAll(100),
            'users' => $this->users->findAll(),
        ];

        return view('admin/activity_logs/index', $data);
    }
}
